<?php
/**
 * Class VSRateType
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 * @version 1.0
 */

class VSRateType
{
    const LIKE  = 1;
    const POINT = 5;

    const TYPE = array(
        self::LIKE  => 'Thích',
        self::POINT => 'Điểm',
    );
}
