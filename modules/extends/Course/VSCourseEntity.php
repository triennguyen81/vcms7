<?php
/**
 * Class VSCourseEntity
 * @category Module
 * @package Course
 * @author [Thịnh Ngô] <thinh.nlh@vietsol.net>
 * @copyright 2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Course 1.0
 */

class VSCourseEntity extends VSEntity
{
    private $__teacher = null;

    public function addTeacher(VSAdminEntity $teacher)
    {
        $this->__teacher = $teacher;
    }

    public function getTeacher()
    {
        return $this->__teacher;
    }
}
