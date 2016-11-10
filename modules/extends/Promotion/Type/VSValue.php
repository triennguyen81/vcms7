<?php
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
