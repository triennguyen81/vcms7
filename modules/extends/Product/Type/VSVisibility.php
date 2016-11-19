<?php
/**
 * Class VSProductVisibility
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductVisibility
{
    const NOT_INDIVIDUALLY = 0;
    const CATALOG          = 1;
    const SEARCH           = 2;
    const CATALOG_SEARCH   = 3;

    const TYPE = array(
        self::CATALOG_SEARCH   => "Danh mục, Tìm kiếm",
        self::CATALOG          => "Danh mục",
        self::SEARCH           => "Tìm kiếm",
        self::NOT_INDIVIDUALLY => "Không hiển thị một mình",
    );

    function getTypes()
    {
        return self::TYPE;
    }
}
