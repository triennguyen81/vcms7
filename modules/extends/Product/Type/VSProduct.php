<?php
/**
 * Class VSProductType
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSProductType
{
    const SIMPLE       = 1;
    const VIRTUAL      = 2;
    const CONFIGURABLE = 3;
    const GROUPED      = 4;
    const BUNDLE       = 5;
    /**
     * Types list and their names.
     * @var array
     */
    const TYPE         = [
        self::SIMPLE       => 'Simple Product',
        self::VIRTUAL      => 'Virtual Product',
        self::CONFIGURABLE => 'Configurable Product',
        self::GROUPED      => 'Grouped Product',
        self::BUNDLE       => 'Bundle Product'
    ];

    const KEY = [
        self::SIMPLE       => 'simple',
        self::VIRTUAL      => 'virtual',
        self::CONFIGURABLE => 'configurable',
        self::GROUPED      => 'grouped',
        self::BUNDLE       => 'bundle'
    ];

    /**
     * For parsing from key to value
     */
    const VALUE = [
        'simple' => self::SIMPLE,
        'virtual' => self::VIRTUAL,
        'configurable' => self::CONFIGURABLE,
        'grouped' => self::GROUPED,
        'bundle' => self::BUNDLE
    ];
}
