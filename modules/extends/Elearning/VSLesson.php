<?php
/**
 * Class VSLesson
 */

class VSLesson
{

    private $__entity;
    private $__start;
    private $__end;
    private $__order;
    private $__Expires;
    protected $_fieldPrefix='classes_lessons_';
    
    public function init($data=array()){
        $this->__start=$data[$this->_fieldPrefix.'start_time'];
        $this->__end=$data[$this->_fieldPrefix.'end_time'];
        $this->__order=$data[$this->_fieldPrefix.'order'];
    }

    /**
     * GetInstance
     * @return $__instance
     */

    public function __construct(VSElearningEntity $entity=null,$data=array())
    {
        $this->__entity=$entity;
        $this->init($data);
    }

    public function getId(){
        if(!$this->__entity instanceof VSElearningEntity)
            return 0;

        return $this->__entity->getId();
    }

    public function getStart(){
        return $this->__start;
    }

    public function getEnd(){
        return $this->__end;
    }
    
    public function getOrder(){
        return $this->__order;
    }
    
    public function isExpires(){
        $currentTime = date('Y-m-d h:i:s');
        $start_time = self::getStart();
        $end_time = self::getEnd();

        if(empty($start_time) && empty($end_time))
        {
            return true;
        }

        if(empty($start_time))
        {
            if($currentTime <= $end_time){
                return true;
            }
        }

        if(empty($end_time)){
            if($currentTime > $start_time){
                return true;
            }
        }

        if(($start_time <= $currentTime) && ($currentTime <=$end_time)){
            return true;
        }
        
        return false;
    }

    public function entity(){
        return $this->__entity;
    }
}
