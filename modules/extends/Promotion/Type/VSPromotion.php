<?php
/**
 * Class VSPromotionType
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSPromotionType
{
    const EARN_COIN     = 1; // Earning coin
    const USE_COIN      = 2; // Using coin
    const DISCOUNT      = 5; // Directly discount
    const QUANTITY      = 10; // Quantity promotion like buy one get discount
    const COUPON_CODE   = 15; // Promotion by coupon code
    const PRODUCT_GROUP = 20; // Promotion by product group
    const ONEPAY        = 30; // Promotion by onepay

    const TYPE = array(
        self::COUPON_CODE   => 'Mã khuyến mãi',
        self::EARN_COIN     => 'Tích luỹ xu',
        self::USE_COIN      => 'Sử dụng xu',
        self::DISCOUNT      => 'Giảm giá trực tiếp',
        self::QUANTITY      => 'Số lượng',
        self::PRODUCT_GROUP => 'Nhóm sản phẩm',
        self::ONEPAY        => 'Thanh Toám ONEPAY',
    );
}   
