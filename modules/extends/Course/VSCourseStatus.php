<?php
/**
 * Class VSCourseStatus
 * @category Module
 * @package Email
 * @author Dinh Nguyen <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSCourseStatus
{
    const ACTIVE   = 1;
    const DEACTIVE = 0;
    const CLOSE    = 2;

    const STATUS = [
        self::ACTIVE   => 'Hiện',
        self::DEACTIVE => 'Ẩn',
        self::CLOSE    => 'Đóng',
    ];
}
