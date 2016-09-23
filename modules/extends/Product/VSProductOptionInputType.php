<?php
/**
 * Class VSProductOptionInputType
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductOptionInputType {
    const DROPDOWN = 1;
    const RADIO = 2;
    const CHECKBOX = 3;
    const MULTIPLE = 4;
    const TYPE = array(
        1 => 'Simple Product',
        2 => 'Virtual Product',
        3 => 'Configurable Product',
        4 => 'Grouped Product',
        5 => 'Bundled Product',
        6 => 'Downloadable Product'
    );
}
