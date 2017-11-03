<?php
/**
 * Class VSPromotionCouponCodeType
 * This class for constant defining types of Promotion Coupon Code.
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.2, Promotion 1.0
 */

class VSPromotionCouponCodeType
{
    const PRIVATE_CODE = 1;
    const PUBLIC_CODE  = 2;
    const MULTI_CODE   = 3;

    const TYPE = array(
        self::PRIVATE_CODE => 'Mã riêng',
        self::PUBLIC_CODE  => 'Mã chung',
        self::MULTI_CODE   => 'Mã nhiều lần',
    );
}
