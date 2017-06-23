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

    public function discount($product = null, $quantity = 0) {
        if(empty($quantity) || !$product instanceof VSProductEntity) return 0;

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
                continue;
            }

            $discount = $discountQuantity*($productSellPrice*$promotion->getValue()/100);
        }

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
