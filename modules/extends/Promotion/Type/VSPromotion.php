<?php
/**
 * Class VSPromotionType
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSPromotionType
{
    const EARN_COIN = 1; // Earning coin
    // const USE_COIN  = 2; // Using coin
    // const DISCOUNT  = 5; // Directly discount
    // const QUANTITY  = 10; // Quantity promotion like buy one get one free
    const COUPON_CODE = 15; // Promotion by coupon code

    const TYPE = array(
        self::COUPON_CODE => "Mã khuyến mãi",
        self::EARN_COIN => "Tích luỹ xu",
        // self::USE_COIN  => "Sử dụng xu",
        // self::DISCOUNT  => "Giảm giá trực tiếp",
        // self::QUANTITY  => "Mua x A tặng y B",
    );

    public static function getTypes()
    {
        return self::TYPE;
    }
}
