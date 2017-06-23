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
    private $__promotions = array();
    private $__quantities = array();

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

    public function getPromotions() {
        return $this->__promotions;
    }

    public function getQuantityPromotions() {
        return $this->__quantities;
    }

    public function getByPromotionId($promotionId = 0) {
        if(empty($promotionId)) return false;
        if(!isset($this->__promotions[$promotionId])) return false;

        return $this->__promotions[$promotionId];
    }

    public function addPromotion(VSPromotionEntity $promotion) {
        $this->__promotions[$promotion->getId()] = $promotion;

        if($promotion->getType() == VSPromotionType::QUANTITY) {
            $this->__quantities[$promotion->getId()] = $promotion;
        }
    }

    private function __construct() {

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
