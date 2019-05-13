<?php
/**
 * Class VSElearningTeacherModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningTeacherModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'teachers_classes';
     protected $_primaryKey     = 'teachers_classes_id';
     protected $_fieldPrefix    = 'teachers_classes_';

     protected $_tableUser = TABLE_PREFIX.'users';
     protected $_prefixUser = 'users_';

     public $modelUser = null;

     public function getByClassId($classId = 0) {
         if (empty($classId)) {
             throw new VSExeption(__METHOD__ . ' - Class id is empty');
         }

         if (!VSSetting::s(VSRequest::vs(0) . '_has_teacher', 1) || !VSModule::checkInstall('User')) {
             return [];
         }

         $classId = intval($classId);

         $sql = 'SELECT uc.*, u.* FROM ' . $this->_tableName . ' uc
            LEFT JOIN '.$this->_tableUser.' u
                ON u.'.$this->_prefixUser.'id = uc.'.$this->_fieldPrefix.'teacher_id
            WHERE uc.' . $this->_fieldPrefix . 'class_id = ' . $classId . '
            ORDER BY uc.' . $this->_fieldPrefix . 'created_at DESC';

         $data = $this->query($sql);
         if(empty($data)) return [];

         foreach ($data as $row) {
             $user = $this->modelUser->parseEntity($row);
             $teacher = $this->parseEntity($row);
             $teacher->addUser($user);

             $teachers[$teacher->getId()] = $teacher;
         }

        return $teachers;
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
         return $this->modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));
     }
}
