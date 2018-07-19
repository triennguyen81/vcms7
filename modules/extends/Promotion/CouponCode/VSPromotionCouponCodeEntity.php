<?php
/**
 * Class VSPromotionCouponCodeEntity
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeEntity extends VSPromotionTypeEntity
{
    private $__usedUserIds = array();

    private $__promotion = null;
    private $__limit        = 0;
    private $__usedQuantity = 0;
    private $__objects      = array();
    private $__orders       = array(); // array of Order Entities
    
    public function setPromotion(VSPromotionEntity $promotion) {
        $this->__promotion = $promotion;
    }

    /**
     * Get private var objects
     * @return array value of objects
     */
    public function getObjects()
    {
        return $this->__objects;
    }

    /**
     * Set private var objects
     * @return void
     */
    public function setObjects($arr = array())
    {
        if (is_array($arr)) {
            $this->__objects = $arr;
        }
    }

    /**
     * Get private var orders
     * @return array value of orders
     */
    public function getOrders()
    {
        return $this->__orders;
    }

    /**
     * Set private var orders
     * @param $value var need set for orders
     * @return void
     */
    public function setOrders($arr = array())
    {
        if (is_array($arr)) {
            $this->__orders = $arr;
        }
    }

    public function getOrdersTotal()
    {
        $total = 0;
        foreach ($this->__orders as $order) {
            $total += ($order->getShippingFee() + $order->getTotal());
        }

        return $total;
    }

    public function getUsedQuantity()
    {
        return $this->__usedQuantity;
    }

    public function setUsedQuantity($quantity = 0)
    {
        $this->__usedQuantity = $quantity;
    }

    public function getLimit()
    {
        return $this->__limit;
    }

    public function setLimit($limit = 0)
    {
        $this->__limit = $limit;
    }

    public function hasUsedByUserId($userId = 0)
    {
        if (in_array($userId, $this->__usedUserIds)) {
            return true;
        }

        return false;
    }

    public function addUsedUserId($userId = 0)
    {
        $this->__usedUserIds[] = $userId;
    }

    /**
     * Retrieve promotion of coupon code.
     * @return VSPromotionEntity
     */
    public function promotion()
    {
        return $this->__promotion;
    }

    /**
     * Parse a price with apllied coupon code.
     * @param  integer $price - Price to parse.
     * @return float - Parsed price.
     */
    public function parsePrice($price = 0)
    {
        $promotion = $this->firstParent();
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $price = $price - $promotion->getValue();
            return $price;
        }

        $price = $price * (100 - $promotion->getValue()) / 100;
        return $price;
    }

    public function __construct()
    {
    }
}
