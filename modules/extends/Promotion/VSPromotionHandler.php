<?php
/**
 * Class VSPromotionHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionHandler
{
    private static $__instance          = null;
    private $__valueToCoin              = 0;
    private $__coinToValue              = 0;
    private $__types                    = array();
    private $__inputCouponCodePromotion = null;
    private $__discountedByQuantity     = array();
    private $__discountedByCouponCode   = array();

    private $__totalDiscount = null;

    const PROMOTION_SAVING_KEY   = 'promotion_id';
    const COUPON_CODE_SAVING_KEY = 'promotion_coupon_code_id';
    const PROMOTION_LOG_KEY      = 'promotion_logs';

    /**
     * Clean all applied promotion.
     */
    public function clear()
    {
        $this->removeInputCouponCode();
        VSSession::forget(self::PROMOTION_LOG_KEY);
    }

    /**
     * Get saved promotion ids.
     * @return array
     */
    public function getSavedPromotionIds()
    {
        $savedPromotionIds = VSSession::get(self::PROMOTION_LOG_KEY);
        if (empty($savedPromotionIds)) {
            $savedPromotionIds = array();
        }

        return $savedPromotionIds;
    }
    /**
     * Save applied promotion id for logging later.
     * @param  integer $promotionId
     */
    public function savePromotionId($promotionId = 0)
    {
        if (empty($promotionId)) {
            return;
        }

        $savedPromotionIds = $this->getSavedPromotionIds();
        $savedPromotionIds = VSArray::add(array($promotionId => true), $savedPromotionIds);
        VSSession::set(self::PROMOTION_LOG_KEY, $savedPromotionIds);
    }
    /**
     * Get discounted price by coupon code promotion.
     * @param  VSCartItemEntity $item
     * @return integer
     */
    public function discountByCouponCode(VSCartItemEntity $item)
    {
        $product = $item->product();
        if (!$product instanceof VSProductEntity) {
            return 0;
        }

        // Get from soft cache
        if (isset($this->__discountedByCouponCode[$product->getId()])) {
            return $this->__discountedByCouponCode[$product->getId()];
        }

        $quantity  = $item->quantity();
        $promotion = $this->__inputCouponCodePromotion;

        if (empty($quantity)
            || !$promotion instanceof VSPromotionEntity
            || !$promotion->hasProduct($product)
            || $promotion->getType() != VSPromotionType::COUPON_CODE
            || $promotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
            if ($promotion) {
                if ($promotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
                    $this->savePromotionId($promotion->getId());
                }
            }

            return 0;
        }

        $total = $item->total();
        if (empty($total)) {
            return 0;
        }

        // If price is fixed, just return the value
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $discount = $promotion->getValue();

            $this->savePromotionId($promotion->getId());
            if ($discount > $total) {
                $discount = $total;
            }

            $this->__discountedByCouponCode[$product->getId()] = $discount;
            return $discount;
        }

        $discountByQuantity = $this->discountByQuantity($item);
        $total -= $discountByQuantity;

        $discount                                          = $total * $promotion->getValue() / 100;
        $discount                                          = VSNumber::roundDown($discount);
        $this->__discountedByCouponCode[$product->getId()] = $discount;

        $this->savePromotionId($promotion->getId());

        return $discount;
    }

    /**
     * Get total discount of all items.
     * @return float
     */
    public function totalDiscount()
    {
        // If total discount is already calculated, just return it
        /*if (null !== $this->__totalDiscount) {
        return $this->__totalDiscount;
        }*/

        $totalDiscount = 0;
        foreach ($this->__discountedByQuantity as $discount) {
            $totalDiscount += $discount;
        }

        foreach ($this->__discountedByCouponCode as $discount) {
            $totalDiscount += $discount;
        }

        /*if ($this->__inputCouponCodePromotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
        $cart = VSModel::getInstance()->load("Cart")->get();
        $totalDiscount += ($cart->calculateTotal() * $this->__inputCouponCodePromotion->getValue() / 100);
        }*/

        $this->__totalDiscount = $totalDiscount;

        return $totalDiscount;
    }

    public function removeInputCouponCode()
    {
        VSSession::forget(self::PROMOTION_SAVING_KEY);
        $this->__inputCouponCodePromotion = null;
    }

    public function getInputCouponCode()
    {
        if (null === $this->__inputCouponCodePromotion) {
            return false;
        }

        return $this->__inputCouponCodePromotion;
    }

    public function addInputCouponCodePromotion(VSPromotionEntity $promotion)
    {
        if ($promotion->getType() != VSPromotionType::COUPON_CODE) {
            return;
        }

        $this->__inputCouponCodePromotion = $promotion;
        $this->addPromotion($promotion);

        VSSession::set(self::PROMOTION_SAVING_KEY, $promotion->getId());

        if ($code = VSRequest::post('coupon_code')) {
            VSSession::set(self::COUPON_CODE_SAVING_KEY, VSRequest::post('coupon_code'));
        }
    }

    public function calculateOrderItemCoinEarning(VSPromotionEntity $promotion, VSOrderItemEntity $orderItem)
    {
        $total = $orderItem->total();
        // For fixed value type
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            return VSNumber::roundDown($total / $this->__valueToCoin) + $promotion->getValue();
        }
        // For percent value type
        $coinEarning = VSNumber::roundDown($total / $this->__valueToCoin);
        return $coinEarning + $coinEarning * $promotion->getValue() / 100;
    }

    /**
     * Calculate user's coin earning from an order.
     * @param  VSOrderEntity $order
     * @return integer
     */
    public function calculateOrderCoinEarning(VSOrderEntity $order, $promotionCache = true)
    {
        if (empty($this->__valueToCoin)) {
            return 0;
        }

        if ($promotionCache) {
            $promotions = $this->getEarningCoinPromotions();
        } else {
            $modelPromotion = VSModel::getInstance()->load('Promotion');
            $promotions     = $modelPromotion->getEarnCoinPromotionsByLog($order->getId());
        }

        if (empty($promotions)) {
            return VSNumber::roundDown($order->getTotal() / $this->__valueToCoin);
        }

        $totalCoinEarning = 0;

        if ($promotionCache) {
            foreach ($order->items() as $item) {
                $coinEarning = 0;
                foreach ($promotions as $promotion) {
                    if ($promotion->hasProductId($item->getProductId())) {
                        $coinEarning += $this->calculateOrderItemCoinEarning($promotion, $item);
                    } else {
                        $coinEarning += $item->getTotal() / $this->__valueToCoin;
                    }
                }

                $totalCoinEarning += $coinEarning;
            }
        } else {
            foreach ($promotions as $promotion) {
                // For fixed value type
                if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                    return VSNumber::roundDown($order->getTotal() / $this->__valueToCoin) + $promotion->getValue();
                }
                // For percent value type
                $coinEarning = VSNumber::roundDown($order->getTotal() / $this->__valueToCoin);
                $totalCoinEarning += $coinEarning + $coinEarning * $promotion->getValue() / 100;
            }
        }

        return $totalCoinEarning;
    }

    /**
     * Calculate total for cart item with promotion.
     * @param  VSCartItemEntity $cartItem
     * @return integer
     */
    public function calculateCartItemTotal(VSCartItemEntity $cartItem)
    {
        $discountByQuantity   = $this->discountByQuantity($cartItem);
        $discountByCouponCode = $this->discountByCouponCode($cartItem);
        $total                = $cartItem->total() - $discountByQuantity - $discountByCouponCode;

        return $total;
    }

    /**
     * Calculuate coin earning of a cart item.
     * @param  VSCartEntity $cartItem
     * @return integer
     */
    public function calculateCoinEarning(VSCartItemEntity $cartItem)
    {
        $promotion = $this->getEarningCoinOf($cartItem);
        if (false === $promotion) {
            return 0;
        }

        $total = $this->calculateCartItemTotal($cartItem);
        // For fixed value type
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $this->savePromotionId($promotion->getId());
            return ($total / $this->__valueToCoin) + $promotion->getValue();
        }
        // For percent value type
        $this->savePromotionId($promotion->getId());
        $coinEarning = $total / $this->__valueToCoin;
        return $coinEarning + $coinEarning * $promotion->getValue() / 100;
    }

    /**
     * Get earning coin promotion of product.
     * @param  VSProductEntity $product
     * @return VSProductEntity
     */
    public function getEarningCoinOf(VSCartItemEntity $cartItem)
    {
        $promotions = $this->getEarningCoinPromotions();
        $product    = $cartItem->product();
        foreach ($promotions as $promotion) {
            if ($promotion->hasProduct($product)) {
                return $promotion;
            }

        }

        return false;
    }

    public function discountByQuantity(VSCartItemEntity $item)
    {
        $quantity = $item->quantity();
        $product  = $item->product();
        if (empty($quantity) || !$product instanceof VSProductEntity) {
            return 0;
        }

        if (isset($this->__discountedByQuantity[$product->getId()])) {
            return $this->__discountedByQuantity[$product->getId()];
        }

        $discount         = 0;
        $productSellPrice = $product->sellPrice($quantity);

        foreach ($this->getQuantityPromotions() as $promotion) {
            if (!$promotion->hasProduct($product)) {
                continue;
            }

            $typeEntity = $promotion->typeEntity();
            if (!$typeEntity instanceof VSPromotionQuantityEntity) {
                continue;
            }

            $modelPromotion     = VSModel::getInstance()->load('Promotion');
            $cart               = VSModel::getInstance()->load('Cart')->get();
            $discountQuantity   = 0;
            $appliedProducts    = $promotion->products();
            $productsQuantities = $promotion->productsQuantities();
            $discountProduct    = $modelPromotion->getDiscountProduct($promotion->getId());
            $cartItems          = $cart->items();

            if (empty($typeEntity->getQuantity()) && $promotion->getType() != VSPromotionType::PRODUCT_GROUP) {
                $discountQuantity = $this->__quantity;
            } elseif ($typeEntity->getType() == VSPromotionQuantityType::EACH) {
                if ($promotion->getType() == VSPromotionType::PRODUCT_GROUP) {
                    $level        = 0;
                    $verifyAmount = 0;
                    foreach ($cartItems as $k => $v) {
                        // $k is product id
                        // $v is cart item entity
                        if (array_key_exists($k, $appliedProducts) && $v->quantity() >= $productsQuantities[$k]) {
                            $tmp   = VSNumber::roundDown($v->quantity() / $productsQuantities[$k]);
                            $level = $level == 0 ? $tmp : $level;

                            if ($tmp < $level) {
                                $level = $tmp;
                            }

                            $verifyAmount++;
                        }
                    }

                    if ($verifyAmount == count($productsQuantities)) {
                        $discountQuantity = $level * $productsQuantities[$item->id()];
                    }
                } else {
                    // promotion type is quantity
                    $discountQuantity = $quantity - $quantity % $typeEntity->getQuantity();
                }
            } else {
                if ($promotion->getType() == VSPromotionType::PRODUCT_GROUP) {
                    // if discount product has exist
                    if ($discountProduct) {
                        $verifyTotal  = 0;
                        $verifyAmount = 0;
                        foreach ($cartItems as $k => $v) {
                            // $k is product id
                            // $v is cart item entity
                            if (array_key_exists($k, $appliedProducts) && $v->quantity() >= $productsQuantities[$k]) {
                                $verifyTotal += VSNumber::roundDown($v->quantity() / $productsQuantities[$k]);
                                $verifyAmount++;
                            }
                        }

                        if ($verifyAmount == count($productsQuantities) && $discountProduct->getId() == $item->id()) {
                            $discountQuantity = VSNumber::roundDown($verifyTotal / count($productsQuantities));
                        }
                    } else {
                        $discountQuantity = VSNumber::roundDown($quantity / $typeEntity->getQuantity());
                    }
                } else {
                    // promotion type is quantity
                    $discountQuantity = VSNumber::roundDown($quantity / $typeEntity->getQuantity());
                }
            }

            if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                $discount = $discountQuantity * ($productSellPrice - $promotion->getValue());
                $this->savePromotionId($promotion->getId());
                break;
            }

            $discount = $discountQuantity * ($productSellPrice * $promotion->getValue() / 100);
            $this->savePromotionId($promotion->getId());
            break;
        }

        $discount                                        = VSNumber::roundDown($discount);
        $this->__discountedByQuantity[$product->getId()] = $discount;
        return $discount;
    }

    /**
     * Get all promotions.
     * @return array - List of VSPromotionEntity.
     */
    public function getPromotions()
    {
        $result = array();
        foreach ($this->__types as $type => $promotions) {
            $result += $promotions;
        }

        return $result;
    }

    /**
     * Get all promotions with earning coin type.
     * @return array - array of VSPromotionEntity or empty array.
     */
    public function getEarningCoinPromotions()
    {
        if (isset($this->__types[VSPromotionType::EARN_COIN])) {
            return $this->__types[VSPromotionType::EARN_COIN];
        }

        return array();
    }

    /**
     * Get all promotions with quantity type.
     * @return mixed - array of VSPromotionEntity or false.
     */
    public function getQuantityPromotions()
    {
        if (isset($this->__types[VSPromotionType::QUANTITY])) {
            return $this->__types[VSPromotionType::QUANTITY];
        }

        if (isset($this->__types[VSPromotionType::PRODUCT_GROUP])) {
            return $this->__types[VSPromotionType::PRODUCT_GROUP];
        }

        return array();
    }

    /**
     * Get a promotion by its id.
     * @param  integer $promotionId
     * @return mixed - VSPromotionEntity or false.
     */
    public function getByPromotionId($promotionId = 0)
    {
        if (empty($promotionId)) {
            return false;
        }

        foreach ($this->__types as $type => $promotions) {
            if (isset($promotions[$promotionId])) {
                return $promotions[$promotionId];
            }

        }

        return false;
    }

    /**
     * Add a promotion to this handler.
     * @param  VSPromotionEntity $promotion
     */
    public function addPromotion(VSPromotionEntity $promotion)
    {
        $this->__types[$promotion->getType()][$promotion->getId()] = $promotion;
    }

    private function __construct()
    {
        $this->__valueToCoin = intval(VSSetting::s('coin_value_to_coin', '10000'));
        $this->__coinToValue = intval(VSSetting::s('coin_to_value', '5'));
        // Loading applied promotion coupon code
        $promotionId = VSSession::get(self::PROMOTION_SAVING_KEY);
        if (!empty($promotionId)) {
            $modelPromotion = VSModel::getInstance()->load('Promotion');
            $promotion      = $modelPromotion->getItem($promotionId, true);

            if ($promotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
                $couponCode = VSSession::get(self::COUPON_CODE_SAVING_KEY);

                if (!empty($couponCode)) {
                    if ($tmp = $modelPromotion->getByCouponCode($couponCode)) {
                        $promotion = $tmp;
                    } else {
                        VSSession::forget(self::PROMOTION_SAVING_KEY);
                        VSSession::forget(self::COUPON_CODE_SAVING_KEY);
                        return;
                    }
                }
            }

            if ($promotion->getStatus() < 1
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
