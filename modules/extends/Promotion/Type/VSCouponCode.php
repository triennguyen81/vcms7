<?php
/**
 * Class VSPromotionCouponCodeType
 * This class for constant defining types of Promotion Coupon Code.
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.2, Promotion 1.0
 */

class VSPromotionCouponCodeType
{
    /**
     * Private coupon code type are codes that go together with selected users.
     * Only users selected can use it and use once time.
     * @var integer
     */
    const PRIVATE_CODE = 1;
    /**
     * Public multi code type are codes that can be used by any user. This type has some
     * followings criterias:
     *      - There has been quantity using tracking if enabled. Otherwise,
     *      can be use many times but one unique code per order.
     *      - User does not need to login to use this.
     * @var integer
     */
    const PUBLIC_MCODE = 11;
    /**
     * Multiple time coupon code are codes that can be used by any user
     * and multiple but only once per order.
     * @var integer
     */
    const MULTI_CODE  = 3;
    const ONEPAY_CODE = 30;

    const TYPE = array(
        self::PRIVATE_CODE => 'Mã riêng',
        self::PUBLIC_MCODE => 'Mã chung',
        self::MULTI_CODE   => 'Mã nhiều lần',
        self::ONEPAY_CODE  => 'Thanh toán Onepay',
    );
}
