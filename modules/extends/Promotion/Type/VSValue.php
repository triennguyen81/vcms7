<?php
class VSPromotionValueType
{
    // const CONVERT = 1; // Convert value to coin
    const FIXED   = 2; // Fixed promotion value
    const PERCENT = 3;

    const TYPE = array(
        self::PERCENT => "Phần trăm",
        self::FIXED => "Số tiền"
    );
}
