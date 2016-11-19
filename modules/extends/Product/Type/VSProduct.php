<?php
/**
 * Class VSProductType
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductType
{
    const SIMPLE       = 1;
    const VIRTUAL      = 2;
    const CONFIGURABLE = 3;
    const GROUPED      = 4;
    const BUNDLE       = 5;
    const TYPE         = array(
        self::SIMPLE       => array('simple', 'Simple Product'),
        self::VIRTUAL      => array('virtual', 'Virtual Product'),
        self::CONFIGURABLE => array('configurable', 'Configurable Product'),
        self::GROUPED      => array('grouped', 'Grouped Product'),
        self::BUNDLE       => array('bundle', 'Bundle Product'),
    );

    /**
     * Get product type.
     * @param  integer $value - Type value to get type.
     * @return string         - Type key: simple, virtual, etc.
     */
    function getType($value = 0)
    {
        $type = self::TYPE[$value][0];
        if (empty($type)) {
            $type = self::TYPE[self::SIMPLE][0];
        }

        return $type;
    }
}
