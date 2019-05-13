<?php
/**
 * Class VSElearningSubjectModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

require_once VS_CORE_PATH.'Category'.DS.'VSCategoryModel'.PHP_EXT;

class VSElearningSubjectModel extends VSCategoryModel {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'categories';
     protected $_primaryKey     = 'categories_id';
     protected $_fieldPrefix    = 'categories_';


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

     public function loadByExercises($exercises = []) {
         $subjects = $this->getAll();

         $modelCategory = VSModel::load('Category');
         $modelCategoryObject = VSModel::load($modelCategory, 'CategoryObject');
         $modelCategoryObject->mapItems($exercises, $subjects);

         return $subjects;
     }

     public function loadByLessons($lessons = []) {
         $subjects = $this->getAll();

         $modelCategory = VSModel::load('Category');
         $modelCategoryObject = VSModel::load($modelCategory, 'CategoryObject');
         $modelCategoryObject->mapItems($lessons, $subjects);

         return $subjects;
     }

     public function getAll()
     {
         return $this->getByModule('Elearning');
     }
}
