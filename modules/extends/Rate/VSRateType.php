<?php
/**
 * Class VSRateType
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSRateType
{
    const LIKE     = 1;
    const WISHLIST = 3;
    const POINT    = 5;

    const TYPE = array(
        self::LIKE     => 'Thích',
        self::WISHLIST => 'Danh sách yêu thích',
        self::POINT    => 'Điểm',
    );
}
