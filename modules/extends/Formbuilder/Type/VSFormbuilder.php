<?php
/**
 * Class VSAttributeFormbuilderType
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

class VSFormbuilderType {
    const RANGE = 1;
    // const CATEGORY = 2;
    // const LOCATION = 3;
    const TYPE = array(
        self::RANGE => "Khoảng (Từ x đến y)",
        // self::CATEGORY => "Danh mục",
        // self::LOCATION => "Địa điểm"
    );
}
