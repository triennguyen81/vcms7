<?php
/**
 * Class VSElearningEntity
 */

class VSElearningExerciseEntity extends VSEntity
{	
	protected $__answers=array();
    /**
     * GetInstance
     * @return $__instance
     */
    public function __construct()
    {

    }
 	
 	public function answers(){
 		return $this->__answers;
 	}
 	public function addAnswers($answers = array()){
        if(empty($answers)) return;
        $this->__answers = $answers;
    }
}
