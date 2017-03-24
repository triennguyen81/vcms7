<?php
/**
 * Class VSElearningClassEntity
 */

class VSElearningClassEntity extends VSEntity
{

	protected $__teachers=array();
	protected $__lessons=array();
    protected $__students = array();
    protected $__exercises = array();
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

    public function teachers() {
        return $this->__teachers;
    }

    public function addLessons($lessons = array()) {
        if(empty($lessons)) return;
        
        $this->__lessons += $lessons;
    }

    public function lessons() {
        return $this->__lessons;
    }

    public function addStudents($students = array()){
        if(empty($students)) return;
        $this->__students = $students;
    }
    
    public function students(){
        return $this->__students;
    }
    
    public function addExercises($exercises = array()){
        if(empty($exercises)) return;
        $this->__exercises = $exercises;
    }

    public function exercises(){
        return $this->__exercises;
    }

    
}
