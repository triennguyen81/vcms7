<?php
/**
 * Class VSPromotionCouponCodeEntity
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeEntity extends VSEntity {

	public function parsePrice($price = 0) {
        $promotion = $this->firstParent();
        if($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $price = $price - $promotion->getValue();
            return $price;
        }

        $price = $price*(100-$promotion->getValue())/100;
        return $price;
    }

    public function __construct()  {
    }
}
