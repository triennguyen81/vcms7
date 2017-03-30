<?php
/**
 * Class VSElearningModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSElearningModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'lessons';
     protected $_primaryKey     = 'lessons_id';
     protected $_fieldPrefix    = 'lessons_';
     protected $_entityHasParents = true;

     protected $_categoryObjectTable = TABLE_PREFIX.'categories_objects';
     protected $_categoryObjectPrefix = 'categories_objects_';

     protected $_clTableName      = TABLE_PREFIX . 'classes_lessons';     
     protected $_clPrefix    = 'classes_lessons_';

     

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
     /**
     * Get related articles of an object.
     * @param  integer $classId
     * @return array - List of VSLessionEntity
     */
    public function getByClassId($classId = 0)
    {
        require_once 'VSLesson.php';
        
        if (empty($classId)) {
            throw new VSExeption(__METHOD__ . " - Object or object id is empty");
        }

        $moduleName = VSModule::parseModuleName($classId);
        $classId   = intval($classId);

        $sql = "SELECT a.*,o.* FROM " . $this->_tableName . " a " .
        "LEFT JOIN " . $this->_clTableName . " o " .
        "ON a." . $this->_primaryKey . "=o." . $this->_clPrefix . "lesson_id " .
        "WHERE o." . $this->_clPrefix . "class_id=". $classId." ".
        "ORDER BY a." . $this->_fieldPrefix . "created_at DESC," . $this->_primaryKey . " DESC";
        $data = $this->query($sql, array($moduleName, $objectId));
        $lessons=array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $lesson=new VSLesson($item,$row);
            $lessons[$lesson->getId()]=$lesson;
        }
        return $lessons;
    }
     public function getByCategory($id = 0)
     {
         $categoryModel       = VSModel::getInstance()->load('Category');
         $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

         $categories = $categoryModel->getModuleCategories('Elearning');
         if(empty($categories)) return array();

         $sql = "SELECT l.* FROM " . $this->_tableName . " l " .
         "LEFT JOIN " . $this->_categoryObjectTable . " co " .
         "ON co." . $this->_categoryObjectPrefix . "item_id=l." . $this->_primaryKey.
         " AND co." . $this->_categoryObjectPrefix . "object_type=" . $this->doQuote('Elearning').
         " WHERE co." . $this->_categoryObjectPrefix . "categories_id=" . intval($id).
         " ORDER BY l." . $this->_fieldPrefix . "order DESC";

         $data     = $this->getPagingByCustomSQL($sql);
         $lessons = $this->parseEntities($data);

         $categoryObjectModel->loadCategoriesForItems($lessons, $categories);

         return $lessons;
     }

     public function getAll($filters = array())
     {
         if (isset($filters['category'])) {
             if (is_numeric($filters['category'])) {
                 return $this->getByCategory($filters['category']);
             }
         }

         $elements = array();
         $where    = array();
         if (isset($filters['active']) && $filters['active'] === true) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }

         $elements['where'] = $where;

         $data     = $this->getPaging($elements);
         $lessons  = $this->parseEntities($data);

         return $lessons;
     }
     
    public function getItem($itemId = 0, $reload = false)
    {
        $lesson = parent::getItem($itemId, $reload);
        $modelExercise = VSModel::getInstance()->load($this, "Exercise");
        $exercise = $modelExercise->getExerciseObjects('lesson', array($lesson->getId()));
        $lesson->addExercises($exercise);
        return $lesson;
    }
}
