<?php
class VSPromotionQuantityType
{
    const EACH = 1; // E.g. Buy from 2 and above got discount each 2
    const NTH  = 2; // E.g. Buy from 2 and above got discount only 2nd

    const TYPE = array(
        self::EACH => 'Mua (n), giảm giá trên mỗi (n)',
        self::NTH  => 'Mua (n), giảm sản phẩm thứ (n)',
    );
}
