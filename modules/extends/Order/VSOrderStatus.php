<?php
/**
 * Class VSOrderStatus
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSOrderStatus
{
    const CHECKING_OUT   = 0; // Checking out
    const PENDING_COD    = 1; // Pending, charge on delivery
    const PENDING_UNPAID = 2;
    const PENDING_ATM    = 3; // Pending, charge by banking acount - Old code: 10
    const PENDING_PAID   = 4; // Pending, paid - Old code: 3
    const DELIVERY       = 20; // On delivery - Old code: 4
    const RECEIVED       = 40; // Old code: 5
    const FINISHED       = 60; // Old code: 6
    const CANCELED       = 99; // Old code: 9
    const UNDEFINED      = 100; // This is for developer modified to update avoid checking out status

    const STATUS = [
        self::CHECKING_OUT   => 'Đang đặt hàng',
        self::PENDING_COD    => 'Chờ xử lý (COD)',
        self::PENDING_ATM    => 'Chờ chuyển khoản ngân hàng',
        self::PENDING_UNPAID => 'Chờ xử lý (Chưa thanh toán)',
        self::PENDING_PAID   => 'Chờ xử lý (Đã thanh toán)',
        self::DELIVERY       => 'Đang giao hàng',
        self::RECEIVED       => 'Đã nhận hàng',
        self::FINISHED       => 'Hoàn tất giao dịch',
        self::CANCELED       => 'Huỷ',
        self::UNDEFINED      => 'Chưa xác định',
    ];

    const LABEL_CLASS = [
        self::CHECKING_OUT   => 'primary',
        self::PENDING_COD    => 'danger',
        self::PENDING_ATM    => 'danger',
        self::PENDING_UNPAID => 'danger',
        self::PENDING_PAID   => 'danger',
        self::DELIVERY       => 'warning',
        self::UNDEFINED      => 'warning',
        self::RECEIVED       => 'info',
        self::FINISHED       => 'success',
        self::CANCELED       => 'gray',
    ];
}

class VSPaymentType
{
    const COD             = 1;
    const ONEPAY_LOCAL    = 2;
    const ONEPAY_INTL     = 3;
    const BAOKIM          = 20;
    const ATM             = 25;
    const TRANSFER = 26;
    const STRIPE = 30;

    const TYPE = [
        self::COD             => 'Thanh toán khi nhận hàng',
        self::ONEPAY_LOCAL    => 'Thẻ nội địa Onepay',
        self::ONEPAY_INTL     => 'Thẻ quốc tế Onepay',
        self::BAOKIM          => 'Thanh toán Bảo Kim',
        self::ATM             => 'Thanh toán tài khoản ngân hàng',
        self::TRANSFER => 'Thanh toán chuyển khoản',
        self::STRIPE => 'Cổng thanh toán Stripe'
    ];

    const GATEWAY = [
        self::COD             => 'Cod',
        self::ONEPAY_LOCAL    => 'Onepay',
        self::ONEPAY_INTL     => 'Onepay',
        self::BAOKIM          => 'Baokim',
        self::ATM             => 'Atm',
        self::TRANSFER => 'Transfer',
        self::STRIPE => 'Stripe'
    ];
}
