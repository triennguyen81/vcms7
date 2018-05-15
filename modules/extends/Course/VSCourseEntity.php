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
    private $__goals   = null;

    public function addTeacher(VSAdminEntity $teacher)
    {
        $this->__teacher = $teacher;
    }

    public function getTeacher()
    {
        return $this->__teacher;
    }
    public function addGoal($goals = [])
    {
        $this->__goals = $goals;
    }
    public function getGoal()
    {
        return $this->__goals;
    }
}
