<?php
/**
 * Class VSElearningEntity
 */

class VSElearningEntity extends VSEntity
{	
    /**
     * GetInstance
     * @return $__instance
     */
    protected $__exercises = array();
    public function __construct()
    {

    }
    
    public function addExercises($exercises = array()){
        if(empty($exercises)) return;
        $this->__exercises = $exercises;
    }

    public function exercises(){
        return $this->__exercises;
    }    
}
