<?php

class VSExercise{
	private $__entity;
    private $__end;
    protected $_fieldPrefix='exercises_objects_';


    public function init($data=array()){
        $this->__end=$data[$this->_fieldPrefix.'end_time'];
    }

    public function __construct(VSElearningExerciseEntity $entity=null,$data=array())
    {
        $this->__entity=$entity;
        $this->init($data);
    }
    public function getId(){
        if(!$this->__entity instanceof VSElearningExerciseEntity)
            return 0;

        return $this->__entity->getId();
    }

    public function getTitle(){
        if(!$this->__entity instanceof VSElearningExerciseEntity)
            return 0;

        return $this->__entity->getTitle();
    }
    public function getEnd(){
        return $this->__end;
    }
    public function entity(){
        return $this->__entity;
    }
}