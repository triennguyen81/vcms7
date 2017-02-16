<?php
/**
 * Class VSElearningClassEntity
 */

class VSElearningClassEntity extends VSEntity
{

	protected $__teachers=array();
	protected $__lessons=array();
    /**
     * GetInstance
     * @return $__instance
     */

    public function __construct()
    {

    }
    public function hasTeacherId($teacherId){
    	if (in_array($teacherId, array_keys($this->__teachers))) {
    		return true;
    	}
    	return false;
    }
    public function addTeachers($teachers = array()) {
        if(empty($teachers)) return;
        
        $this->__teachers += $teachers;
    }
    public function addLessons($lessons = array()) {
        if(empty($lessons)) return;
        
        $this->__lessons += $lessons;
    }
    public function teachers() {
        return $this->__teachers;
    }
    public function lessons() {
        return $this->__lessons;
    }
}
