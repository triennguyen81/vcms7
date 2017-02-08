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

     protected $_tcTableName      = TABLE_PREFIX . 'teachers_classes';     
     protected $_tcPrefix    = 'teachers_classes_';

     protected $_clTableName      = TABLE_PREFIX . 'classes_lessons';     
     protected $_clPrefix    = 'classes_lessons_';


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

         return $classes;
     }
     private function __addTeachers($classId, $teacher_ids=array()){

        if(empty($classId)) {
            $this->back();
            throw new VSException(__METHOD__." - Class id is empty");
        }

        // Start building mass insert query
        $data = array(
            $this->_tcPrefix . 'class_id' => $classId,
        );

        $arrValues = $arrBind = array();
        foreach ($teacher_ids as $id) {
            $data[$this->_tcPrefix . 'teacher_id']        = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }
       
        $insertSql = 'INSERT INTO `' . $this->_tcTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add groups to user error");
        }

        return true;
    }
    private function __addLessons($classId, $lesson_ids=array()){


        if(empty($classId)) {
            $this->back();
            throw new VSException(__METHOD__." - Class id is empty");
        }

        // Start building mass insert query
        $data = array(
            $this->_clPrefix . 'class_id' => $classId,
        );

        $arrValues = $arrBind = array();
        foreach ($teacher_ids as $id) {
            $data[$this->_clPrefix . 'lesson_id']        = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_clTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add groups to user error");
        }

        return true;
    }
}
