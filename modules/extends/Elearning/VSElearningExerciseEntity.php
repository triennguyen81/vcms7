<?php
/**
 * Class VSElearningEntity
 */

class VSElearningExerciseEntity extends VSEntity
{	
	protected $__answers=[];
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
 	public function addAnswers($answers = []){
        if(empty($answers)) return;
        $this->__answers = $answers;
    }
}
