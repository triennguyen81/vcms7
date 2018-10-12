<?php
/**
 * Class VSArticleStatus
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Article 1.5.2
 */

class VSArticleStatus
{
    const DISABLE   = 0;
    const ACTIVE    = 1;
    const ON_HOME   = 2;
    const HIGHLIGHT = 3;
    const NOT_DISABLE = 10;

    const STATUS = array(
        self::DISABLE   => 'Vô hiệu hóa',
        self::ACTIVE    => 'Kích hoạt',
        self::ON_HOME   => 'Hiển thị trang chủ',
        self::HIGHLIGHT => 'Nổi bật',
    );
}
