<?php
/**
 * Class VSProductStatus
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Product 1.4.4
 */

class VSProductStatus {
    const DISABLE = 0;
    const ENABLE = 1;
    const FEATURED = 10;

    const ITEMS = [
        self::DISABLE => 'Vô hiệu hóa',
        self::ENABLE => 'Kích hoạt',
        self::FEATURED => 'Nổi bật'
    ];
}
