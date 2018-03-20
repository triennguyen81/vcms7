<?php
/**
 * Class VSCourseStatus
 * @category Module
 * @package Email
 * @author
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSCourseLectureType
{
    const ARTICLE = 1;
    const VIDEO   = 2;
    const QUIZ    = 3;

    const TYPES = [
        self::ARTICLE => 'Bài Viết',
        self::VIDEO   => 'Video',
        self::QUIZ    => 'Trắc Nghiệm',
    ];
}
