<?php

class VSElearningObjectExerciseEntity extends VSEntity
{
    private $__exercise = null;
    private $__deadline = null;

    public function deadline() {
        return $this->__deadline;
    }
    
    public function getTitle() {
        return $this->__exercise->getTitle();
    }

    public function init($data = [], $fieldPrefix = '')
    {
        parent::init($data);

        $this->__deadline = VSDateTime::createFromFormat(
			VSDateTime::DB_DATETIME, $this->getDeadline()
		);

        return $this;
    }

    public function setExercise(VSElearningExerciseEntity $exercise) {
        $this->__exercise = $exercise;

        return $this;
    }

    public function exercise()
    {
        return $this->__exercise;
    }
}
