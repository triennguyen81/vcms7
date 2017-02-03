<?php
/**
 * Class VSElearningClassModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSElearningClassModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'classes';
     protected $_primaryKey     = 'classes_id';
     protected $_fieldPrefix    = 'classes_';
     //protected $_multipleCategory = true;

     public function add($data = array()) {
         // Begining the transaction
         $this->start();
         parent::setNoCommit();
         $classId = parent::add($data);

         // Add teachers to class
         $this->__addTeachers($classId, $data['teacher_ids']);
         // Add lessons to class
         $this->__addLessons($classId, $data['lesson_ids']);

         $this->end();
     }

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
         $classes = $this->parseEntities($data);

         return $items;
     }
}
