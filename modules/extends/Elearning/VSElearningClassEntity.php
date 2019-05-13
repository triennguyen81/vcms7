<?php
/**
 * Class VSElearningClassEntity
 */

class VSElearningClassEntity extends VSEntity
{

    protected $__teachers  = [];
    protected $__lessons   = [];
    protected $__students  = [];
    protected $__exercises = [];
    /**
     * GetInstance
     * @return $__instance
     */

    public function __construct()
    {

    }
    public function hasTeacherId($teacherId)
    {
        if (in_array($teacherId, array_keys($this->__teachers))) {
            return true;
        }
        return false;
    }

    public function addTeachers($teachers = [])
    {
        if (!empty($teachers)) {
            $this->__teachers += $teachers;
        }

        return $this;
    }

    public function teachers()
    {
        return $this->__teachers;
    }

    public function addLessons($lessons = [])
    {
        if (!empty($lessons)) {
            $this->__lessons += $lessons;
        }

        return $this;
    }

    public function lessons()
    {
        return $this->__lessons;
    }

    public function addStudents($students = [])
    {
        if (empty($students)) {
            return;
        }

        $this->__students = $students;

        return $this;
    }

    public function students()
    {
        return $this->__students;
    }

    public function addExercises($exercises = [])
    {
        if (empty($exercises)) {
            return;
        }

        $this->__exercises = $exercises;
    }

    public function exercises()
    {
        return $this->__exercises;
    }

}
