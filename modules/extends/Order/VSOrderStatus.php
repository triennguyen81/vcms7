<?php

class VSOrderStatus {
    const CHECKING_OUT = 0; // Checking out
    const PENDING_COD = 1; // Pending, charge on delivery
    const PENDING_PAID = 2; // Pending, paid
    const DELIVERY = 3; // On delivery
    const RECEIVED = 4;
    const FINISHED = 5;
    const CANCELED = 9;

    const STATUS = array(
        self::CHECKING_OUT => "Đang đặt hàng",
        self::PENDING_COD => "Chờ xử lý (COD)",
        self::PENDING_PAID => "Chờ xử lý (Đã thanh toán)",
        self::DELIVERY => "Đang giao hàng",
        self::RECEIVED => "Đã nhận hàng",
        self::FINISHED => "Hoàn tất giao dịch",
        self::CANCELED => "Huỷ"
    );
}

class VSPaymentType {
    const COD = 0;
    const ONEPAY_LOCAL = 1;
    const ONEPAY_INTL = 2;

    const TYPE = array(
        self::COD => "Thanh toán khi nhận hàng",
        self::ONEPAY_LOCAL => "Thẻ nội địa Onepay",
        self::ONEPAY_INTL => "Thẻ quốc tế Onepay"
    );
}
