<?php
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
