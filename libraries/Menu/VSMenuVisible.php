<?php
/**
 * Class VSMenuVisible
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1.1
 * @since VCMS 7.5, Menu 1.1.1
 */

class VSMenuVisible {
    const NONE = 0;
    const ADMIN = 1;
    const ALL = 2;

    const TYPE = array(
        self::NONE => 'Không',
        self::ADMIN => 'Chỉ quản trị viên',
        self::ALL => 'Tất cả'
    );
}
