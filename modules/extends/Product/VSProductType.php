<?php
/**
 * Class VSProductType
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductType {
    const SIMPLE = 1;
    const VIRTUAL = 2;
    const DOWNLOADABLE = 2;
    const CONFIGURABLE = 3;
    const GROUPED = 4;
    const BUNDLE = 5;
    const TYPE = array(
        1 => 'Simple Product',
        2 => 'Virtual Product',
        3 => 'Configurable Product',
        4 => 'Grouped Product',
        5 => 'Bundled Product',
        6 => 'Downloadable Product'
    );
}
