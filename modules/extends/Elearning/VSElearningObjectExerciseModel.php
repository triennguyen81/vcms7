<?php
/**
 * Class VSElearningObjectExerciseModel
 * @category Library
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningObjectExerciseModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'exercises_objects';
     protected $_primaryKey     = 'exercises_objects_id';
     protected $_fieldPrefix    = 'exercises_objects_';
     //protected $_multipleCategory = true;

     public function getByClass(VSElearningClassEntity $class) {
         // return $this->get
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
         // $elements = [];
         // $where    = [$this->_fieldPrefix . '' => ];
         // if ($active) {
         //     $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
         // }
         // $elements['where'] = $where;
         // $elements['pagesize'] = ;
         //
         // $data     = $this->getPaging($elements);
         // $items = [];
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
