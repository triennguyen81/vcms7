<?php
/**
 * Class VSElearningStudenModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */

class VSElearningStudentModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'users_classes';
     protected $_primaryKey     = 'users_classes_id';
     protected $_fieldPrefix    = 'users_classes_';

     protected $_tableUser = TABLE_PREFIX.'users';
     protected $_prefixUser = 'users_';

     public $modelUser = null;

     public function getByClassId($classId = 0) {
         if (empty($classId)) {
             throw new VSException(__METHOD__ . ' - Id class is empty');
         }

         $classId = intval($classId);

         $sql = 'SELECT uc.*, u.* FROM ' . $this->_tableName . ' uc
            LEFT JOIN '.$this->_tableUser.' u
                ON u.'.$this->_prefixUser.'id = uc.'.$this->_fieldPrefix.'user_id
            WHERE uc.' . $this->_fieldPrefix . 'class_id = ' . $classId . '
            ORDER BY uc.' . $this->_fieldPrefix . 'created_at DESC';

         $data = $this->query($sql);

         $users = [];
         foreach ($data as $row) {
             $classUser = $this->parseEntity($row);
             $classUser->addUser($this->modelUser->parseEntity($row));
             $users[$classUser->getId()] = $classUser;
         }

         return $users;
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

         $this->modelUser = VSModel::load('User');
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
