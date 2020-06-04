<?php
/**
 * Class VSProductModerate
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.4, Product 1.4.4
 */

class VSProductModerate {
    /**
     * Product newly created or edited and awaiting for approval
     */
    const AWAITING = 0;
    const BANNED = 10;
    const APPROVED = 20;

    const ITEMS = [
        self::AWAITING => 'Chờ xét duyệt',
        self::BANNED => 'Bị cấm',
        self::APPROVED => 'Đã xét duyệt'
    ];
}
