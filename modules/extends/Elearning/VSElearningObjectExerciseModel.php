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

     public function addToObject($object, $data = [], $objectId = 0)
     {
         if (empty($data)) {
             return;
         }

         $objectId = intval($objectId);
         if (is_object($object)) {
             $objectId = $object->getId();
         } elseif (empty($objectId)) {
             throw new VSException(__METHOD__ . ' - Object or object id is empty');
         }

         // Identify class name
         $moduleName = is_string($object) ? $object : $object->getModuleName();

         // Start building mass insert query
         $dataExercise = [
             $this->_fieldPrefix . 'object_type' => $moduleName,
             $this->_fieldPrefix . 'object_id'   => $objectId,
         ];

         $arrValues = $arrBind = [];
         foreach ($data as $exerciseId => $inputData) {
             $inputDeadline = $inputData['deadlines'];
             if (empty($inputDeadline)) {
                 $deadline = VSDateTime::create()->addDay(30);
             } else {
                 $deadline = VSDateTime::createFromFormat('d/m/Y', $inputDeadline);
             }

             $dataExercise[$this->_fieldPrefix . 'exercise_id'] = intval($exerciseId);
             $dataExercise[$this->_fieldPrefix . 'deadline']    = $deadline->format(VSDateTime::DB_DATETIME);

             $arrValues = VSArray::merge(VSArray::values($dataExercise), $arrValues);
             $arrBind[] = '(?,?,?,?)';
         }

         $insertSql = 'INSERT INTO ' . $this->_tableName . '
             (' . VSDatabase::getColumnString('', array_keys($dataExercise)) . ')
             VALUES ' . implode(',', $arrBind);

         $result = $this->query($insertSql, $arrValues);
         if ($result === false) {
             throw new VSException(__METHOD__ . ' - Add exercises to class error');
         }

         return true;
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
         //     $where = VSArray::merge($where, [$this->_fieldPrefix . 'status' => 1]);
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
         // $this->_items = VSArray::merge($items, $this->_items);
         //
         // return $items;
     }
}
