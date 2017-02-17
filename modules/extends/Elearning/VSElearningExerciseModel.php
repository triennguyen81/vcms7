<?php
/**
 * Class VSElearningExerciseModel
 * @category Module
 * @package Elearning
 * @author Spider (Thanh Tung) <tung.lct@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSElearningExerciseModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'exercises';
     protected $_primaryKey     = 'exercises_id';
     protected $_fieldPrefix    = 'exercises_';

     protected $_oTableName      = TABLE_PREFIX . 'exercises_objects';     
     protected $_oPrefix    = 'exercises_objects_';

      /**
      * Get instance of object for Singleton.
      * @return $__instance - Instance of object.
      */
     public static function getInstance()
     {
         if (null === self::$__instance) {
             self::$__instance = new self();
         }

         return self::$__instance;
     }

     /**
      * Class constructor. A model need to load an enity.
      */
     public function __construct()
     {
         parent::__construct();
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function getAll($active = false)
     {
         $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;

         $data     = $this->getPaging($elements);
         $exercises = $this->parseEntities($data);

         return $exercises;
    }    
}
