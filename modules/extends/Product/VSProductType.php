<?php
/**
 * Class VSProductType
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSProductPriceType {
    const FIXED = 1;
    const PERCENT = 2;
}

class VSProductType {
    const SIMPLE = 1;
    const VIRTUAL = 2;
    const CONFIGURABLE = 3;
    const GROUPED = 4;
    const BUNDLE = 5;
    const TYPE = array(
        self::SIMPLE => array('simple','Simple Product'),
        self::VIRTUAL => array('virtual','Virtual Product'),
        self::CONFIGURABLE => array('configurable','Configurable Product'),
        self::GROUPED => array('grouped','Grouped Product'),
        self::BUNDLE => array('bundle','Bundle Product'),
    );
}

class VSProductOptionInputType {
    const TEXTFIELD = 1;
    const TEXTAREA = 2;
    const FILE = 3;
    const DROPDOWN = 4;
    const RADIO = 5;
    const CHECKBOX = 6;
    const MULTIPLE = 7;
    const DATE = 8;
    const DATETIME = 9;
    const TIME = 10;
    const TYPE = array(
        self::TEXTFIELD => 'Text Field',
        self::TEXTAREA => 'Text Area',
        self::FILE => 'File',
        self::DROPDOWN => 'Drop-down',
        self::RADIO => 'Radio',
        self::CHECKBOX => 'Checkbox',
        self::MULTIPLE => 'Multiple Select',
        self::DATE => 'Date',
        self::DATETIME => 'Date & Time',
        self::TIME => 'Time'
    );

    const GROUP = array(
        self::TEXTFIELD => 'text',
        self::TEXTAREA => 'text',
        self::FILE => 'file',
        self::DROPDOWN => 'select',
        self::RADIO => 'select',
        self::CHECKBOX => 'select',
        self::MULTIPLE => 'select',
        self::DATE => 'date-time',
        self::DATETIME => 'date-time',
        self::TIME => 'date-time'
    );
}
