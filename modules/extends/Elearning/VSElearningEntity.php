<?php
/**
 * Class VSElearningEntity
 */

class VSElearningEntity extends VSEntity
{
    private $__teacher   = null;
    private $__exercises = [];

    public function teacher()
    {
        return $this->__teacher;
    }

    public function addTeacher(VSUserEntity $teacher)
    {
        $this->__teacher = $teacher;

        return $this;
    }

    public function addExercises($exercises = [])
    {
        if (!empty($exercises)) {
            $this->__exercises = $exercises;
        }

        return $this;
    }

    public function exercises()
    {
        return $this->__exercises;
    }
}
