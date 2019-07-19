<?php
/**
 * Class VSElearningClassLessonPublicModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningClassLessonPublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'classes_lessons';
     protected $_primaryKey     = 'classes_lessons_id';
     protected $_fieldPrefix    = 'classes_lessons_';

     protected $_tableLesson  = TABLE_PREFIX . 'lessons';
     protected $_prefixLesson = 'lessons_';

     public $modelLesson = null;

     public function getByClassId($classId = 0) {
         if (empty($classId)) {
             throw new VSExeption(__METHOD__ . ' - Object or object id is empty');
         }

         $classId = intval($classId);

         $currentTime = VSDateTime::create();
         $sql = 'SELECT cl.*, l.* FROM ' . $this->_tableName . ' cl
              LEFT JOIN ' . $this->_tableLesson . ' l
                  ON l.' . $this->_prefixLesson . 'id = cl.' . $this->_fieldPrefix . 'lesson_id
              WHERE cl.' . $this->_fieldPrefix . 'class_id = ' . $classId . '
                AND cl.'.$this->_fieldPrefix.'end_time >= '.$this->doQuote($currentTime->format(VSDateTime::DB_DATETIME)).'
                AND cl.'.$this->_fieldPrefix.'start_time <= '.$this->doQuote($currentTime->format(VSDateTime::DB_DATETIME)).'
              ORDER BY cl.' . $this->_fieldPrefix . 'start_time, cl.' . $this->_fieldPrefix . 'end_time';

         $data = $this->query($sql);
         if (empty($data)) {
             return [];
         }

         $lessons = [];
         foreach ($data as $row) {
             $lesson = $this->modelLesson->parseEntity($row);
             $classLesson = $this->parseEntity($row);
             $classLesson->addLesson($lesson);

             $lessons[$lesson->getId()] = $classLesson;
         }

         return $lessons;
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
         $this->modelLesson = VSModel::load('Elearning');
     }

     public function getAll()
     {
         // $elements = array();
         // $where    = array($this->_fieldPrefix . '' => );
         // if ($active) {
         //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         // }
         // $elements['where'] = $where;
         // $elements['pagesize'] = ;
         //
         // $data     = $this->getPaging($elements);
         // $items = array();
         // foreach ($data as $k => $v) {
         //     $item                     = clone $this->_entity->init($v);
         //     $items[$item->getId()] = $item;
         // }
         //
         // $this->_items = array_merge($items, $this->_items);
         //
         // return $items;
     }
}
