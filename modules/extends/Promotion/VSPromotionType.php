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
        self::EARN_COIN => "Tích luỹ xu",       
        // self::DISCOUNT  => "Giảm giá trực tiếp",
        // self::QUANTITY  => "Mua x A tặng y B",
        self::COUPON_CODE => "Mã khuyến mãi",
        // self::USE_COIN  => "Sử dụng xu",
    );

    function getTypes()
    {
        return self::TYPE;
    }
}

class VSPromotionApplyType
{
    const PRODUCT = 1; // Apply to product separatedly
    const CART    = 5; // Apply to whole cart (not include other fee like tax, fee shipping)
    const PAY     = 10; // Apply to invoice (mean how much on customer pay)

    const TYPE = array(
        self::PRODUCT => "Trên từng sản phẩm",
        self::CART => "Trên giỏ hàng",
        self::PAY => "Trên hoá đơn thanh toán"
    );
}

class VSPromotionValueType
{
    // const CONVERT = 1; // Convert value to coin
    const FIXED   = 2; // Fixed promotion value
    const PERCENT = 3;

    const TYPE = array(
        self::FIXED => "Số tiền",
        self::PERCENT => "Phần trăm"
    );
}

class VSPromotionCouponCodeType {
    const ONCE = 1;
    const MULTIPLE = 2;

    const TYPE = array(
        self::ONCE => "Mã một lần",
        self::MULTIPLE => "Mã nhiều lần"
    );
}
