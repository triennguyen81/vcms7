<?php
class VSPromotionCouponCodeType {
    const ONCE = 1;
    const MULTIPLE = 2;

    const TYPE = array(
        self::ONCE => "Mã một lần",
        self::MULTIPLE => "Mã nhiều lần"
    );
}
