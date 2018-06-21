<?php
/**
 * Class VSCourseStatus
 * @category Module
 * @package Email
 * @author
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSCourseGoalType
{
    const WHO  = 0;
    const NEED = 1;
    const GET  = 2;

    const TYPES = [
        self::WHO  => 'AI CÓ THỂ THAM GIA KHÓA HỌC NÀY',
        self::NEED => 'BẠN CẦN GÌ ĐỂ THAM GIA',
        self::GET  => 'BẠN SẼ NHẬN ĐƯỢC GÌ',
    ];
}
