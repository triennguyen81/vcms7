<?php
/**
 * Class VSPromotionType
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionType {
    const EARN_COIN = 1; // Earning coin
    const USE_COIN = 2; // Using coin
    const DISCOUNT = 5; // Directly discount


    const TYPE = array(
        self::EARN_COIN => "Tích luỹ xu",
        self::USE_COIN => "Sử dụng xu",
        self::DISCOUNT => "Giảm giá trực tiếp"
    );

    public static function getTypes() {
        return self::TYPE;
    }
}

class VSPromotionValueType {
    const CONVERT = 1; // Convert value to coin
    const FIXED = 2; // Fixed promotion value
    const PERCENT = 3;
}
