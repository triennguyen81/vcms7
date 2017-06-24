<?php
/**
 * Class VSPromotionHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionHandler {
    private static $__instance = null;
    private $__valueToCoin = 0;
    private $__coinToValue = 0;
    private $__types = array();
    private $__inputCouponCodePromotion = null;
    private $__discountedByQuantity = array();
    private $__discountedByCouponCode = array();

    private $__totalDiscount = null;

    const PROMOTION_SAVING_KEY = 'promotion_id';

    public function removeInputCouponCode() {
        VSSession::forget(self::PROMOTION_SAVING_KEY);
        $this->__inputCouponCodePromotion = null;
    }

    public function discountByCouponCode(VSCartItemEntity $item) {
        $product = $item->product();
        if(!$product instanceof VSProductEntity) return 0;
        if(isset($this->__discountedByCouponCode[$product->getId()])) {
            return $this->__discountedByCouponCode[$product->getId()];
        }

        $quantity = $item->quantity();
        $promotion = $this->__inputCouponCodePromotion;

        if(empty($quantity)
        || !$promotion instanceof VSPromotionEntity
        || $promotion->getType() != VSPromotionType::COUPON_CODE) return 0;

        $total = $item->total();
        if(empty($total)) return 0;

        $discountByQuantity = $this->discountByQuantity($item);
        $total -= $discountByQuantity;

        $discount = 0;
        if($promotion->getValueType()==VSPromotionValueType::FIXED) {
            $discount = $total-$promotion->getValue();
        }
        else $discount = $total*$promotion->getValue()/100;

        $discount = VSNumber::roundDown($discount);
        $this->__discountedByCouponCode[$product->getId()] = $discount;

        return $discount;
    }

    public function getInputCouponCode() {
        if(null === $this->__inputCouponCodePromotion) return false;

        return $this->__inputCouponCodePromotion->typeEntity();
    }

    public function totalDiscount() {
        if(null !== $this->__totalDiscount) return $this->__totalDiscount;

        $totalDiscount = 0;
        foreach($this->__discountedByQuantity as $discount) {
            $totalDiscount += $discount;
        }

        foreach($this->__discountedByCouponCode as $discount) {
            $totalDiscount += $discount;
        }

        $this->__totalDiscount = $totalDiscount;

        return $totalDiscount;
    }

    public function addInputCouponCodePromotion(VSPromotionEntity $promotion) {
        if($promotion->getType() != VSPromotionType::COUPON_CODE) return;

        $this->__inputCouponCodePromotion = $promotion;
        $this->addPromotion($promotion);
        VSSession::set(self::PROMOTION_SAVING_KEY, $promotion->getId());
    }

    public function calculateCoinEarning(VSOrderEntity $order) {
        if(empty($this->__valueToCoin)) return 0;

        $promotions = $this->getEarningCoinPromotions();
        if(false === $promotions) return $order->getTotal()/$this->__valueToCoin;

        $totalCoinEarning = 0;
        foreach($order->items() as $item) {
            $coinEarning = 0;
            foreach($promotions as $promotion) {
                if($promotion->hasProductId($item->getProductId())) {
                    $coinEarning += $promotion->calculateCoinEarning($item->getTotal(), $this->__valueToCoin);
                }
                else {
                    $coinEarning += $item->getTotal()/$this->__valueToCoin;
                }
            }

            $totalCoinEarning += $coinEarning;
        }

        return VSNumber::roundDown($totalCoinEarning);
    }

    public function getEarningCoinOf(VSProductEntity $product) {
        $promotions = $this->getEarningCoinPromotions();
        foreach($promotions as $promotion) {
            if($promotion->hasProduct($product)) return $promotion;
        }

        return false;
    }

    public function discountByQuantity(VSCartItemEntity $item) {
        $quantity = $item->quantity();
        $product = $item->product();
        if(empty($quantity) || !$product instanceof VSProductEntity) return 0;
        if(isset($this->__discountedByQuantity[$product->getId()])) {
            return $this->__discountedByQuantity[$product->getId()];
        }

        $discount = 0;
        $productSellPrice = $product->sellPrice($quantity);
        foreach($this->getQuantityPromotions() as $promotion) {
            if(!$promotion->hasProduct($product)) continue;

            $typeEntity = $promotion->typeEntity();
            if(!$typeEntity instanceof VSPromotionQuantityEntity) continue;

            $discountQuantity = 0;
            if(empty($typeEntity->getQuantity())) $discountQuantity = $this->__quantity;
            elseif($typeEntity->getType() == VSPromotionQuantityType::EACH) {
                $discountQuantity = $quantity-$quantity%$typeEntity->getQuantity();
            }
            else {
                $discountQuantity = VSNumber::roundDown($quantity/$typeEntity->getQuantity());
            }

            if($promotion->getValueType()==VSPromotionValueType::FIXED) {
                $discount = $discountQuantity*($productSellPrice-$promotion->getValue());
                break;
            }

            $discount = $discountQuantity*($productSellPrice*$promotion->getValue()/100);
            break;
        }

        $discount = VSNumber::roundDown($discount);
        $this->__discountedByQuantity[$product->getId()] = $discount;
        return $discount;
    }

    /**
     * Get all promotions.
     * @return array - List of VSPromotionEntity.
     */
    public function getPromotions() {
        $result = array();
        foreach($this->__types as $type => $promotions) {
            $result += $promotions;
        }

        return $result;
    }

    /**
     * Get all promotions with earning coin type.
     * @return mixed - array of VSPromotionEntity or false.
     */
    public function getEarningCoinPromotions() {
        if(isset($this->__types[VSPromotionType::EARN_COIN])) {
            return $this->__types[VSPromotionType::EARN_COIN];
        }

        return false;
    }

    /**
     * Get all promotions with quantity type.
     * @return mixed - array of VSPromotionEntity or false.
     */
    public function getQuantityPromotions() {
        if(isset($this->__types[VSPromotionType::QUANTITY])) {
            return $this->__types[VSPromotionType::QUANTITY];
        }

        return false;
    }

    /**
     * Get a promotion by its id.
     * @param  integer $promotionId
     * @return mixed - VSPromotionEntity or false.
     */
    public function getByPromotionId($promotionId = 0) {
        if(empty($promotionId)) return false;
        foreach($this->__types as $type => $promotions) {
            if(isset($promotions[$promotionId])) return $promotions[$promotionId];
        }

        return false;
    }

    /**
     * Add a promotion to this handler.
     * @param  VSPromotionEntity $promotion
     */
    public function addPromotion(VSPromotionEntity $promotion) {
        $this->__types[$promotion->getType()][$promotion->getId()] = $promotion;
    }

    private function __construct() {
        $this->__valueToCoin = intval(VSSetting::s('coin_value_to_coin', '10000'));
        $this->__coinToValue = intval(VSSetting::s('coin_to_value', '5'));
        // Loading applied promotion coupon code
        $promotionId = VSSession::get(self::PROMOTION_SAVING_KEY);
        if(!empty($promotionId)) {
            $modelPromotion = VSModel::getInstance()->load("Promotion");
            $promotion = $modelPromotion->getItem($promotionId);

            if($promotion->getStatus() < 1
            || true !== $promotion->isValidNow()) {
                VSSession::forget(self::PROMOTION_SAVING_KEY);
                return;
            }

            $this->addInputCouponCodePromotion($promotion);
        }
    }

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }
}
