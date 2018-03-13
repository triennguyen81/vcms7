<?php
/**
 * Class VSCourseTypes
 * @category Module
 * @package Course
 * @author Thịnh Ngô <thinh.nlh@vietsol.net>
 * @copyright 2018 VCMS Group
 * @version 1.0
 */

class VSCourseTypes
{
    const COMMON     = 1;
    const PARTICULAR = 2;
    const SECRET     = 3;

    const TYPES = [
        self::COMMON     => 'Công khai',
        self::PARTICULAR => 'Riêng tư',
        self::SECRET     => 'Bảo mật',
    ];
}
