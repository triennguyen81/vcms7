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

     public function search($title = "", $columns = array(), $extra = array())
    {
        $result = array();
        // Adding language filter to extra conditions
        // $languageCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        // Converting datetime input value
        if (isset($extra['from'])) {
            $from = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['from'] . ' 00:00:00');
        }

        if (isset($extra['to'])) {
            $to = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['to'] . ' 24:00:00');
        }

        // If title is not empty, using fulltext search for title
        if (!empty($title)) {
            // $conditions['lang'] = $languageCode;

            // if (isset($extra['author'])) {
            //     $conditions['author_id'] = $extra['author'];
            // }

            if (isset($extra['from'])) {
                $conditions['created_at >='] = $from;
            }

            if (isset($extra['to'])) {
                $conditions['created_at <='] = $to;
            }

            // Just for expanding search and ignore virtual module filter
            // if (isset($extra['virtual'])) {
            //     $conditions['virtual'] = $extra['virtual'];
            // }

            $result = parent::search($title, $columns, $conditions);
        } else {
            if (empty($extra['author']) && empty($extra['from']) && empty($extra['to'])) {
                throw new VSException(
                    "Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết",
                    'article_filter_empty'
                );
            }

            $sql = "SELECT * FROM " . $this->_tableName . " WHERE 1=1 ";
            // $this->_fieldPrefix . "lang=" . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) . " ";

            // if ($this->_entity->hasField('virtual')) {
            //     $sql .= "AND " . $this->_fieldPrefix . 'virtual=' . $this->doQuote(VSRequest::vs(0)) . " ";
            // }

            if (!empty($extra['from'])) {
                $sql .= "AND " . $this->_fieldPrefix . 'created_at>=' . $this->doQuote($from) . " ";
            }

            if (!empty($extra['to'])) {
                $sql .= "AND " . $this->_fieldPrefix . 'created_at<=' . $this->doQuote($to) . " ";
            }

            $result = $this->getPagingByCustomSQL($sql);
        }

        $items = array();
        if (!empty($result)) {
            if (empty($title)) {
                foreach ($result as $data) {
                    $item                         = clone $this->_entity->init($data);
                    $this->_items[$item->getId()] = $items[$item->getId()] = $item;
                }
            } else {
                $items = $result;
            }

            // Get categories
            $categoryModel       = VSModel::getInstance()->load('Category');
            $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");
            $requestModule       = VSRequest::vs(0);
            $categories          = array();
            if (!empty($requestModule)) {
                $categories = $categoryModel->getModuleCategories($requestModule);
            }
            $categoryObjectModel->loadCategoriesForItems($items, $categories);
        }
        return $items;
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
        "ORDER BY a." . $this->_fieldPrefix . "order DESC," . $this->_primaryKey . " DESC";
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
         " ORDER BY l." . $this->_fieldPrefix . "order DESC,".$this->_primaryKey.' DESC';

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

        $sql = "SELECT a.* FROM ".$this->_tableName." a ";
        
        /**
         * Determine condition
         */
        $condition = array();
        
       
        if(!empty($filters['ignore_ids'])) {
            $condition[] = "a.".$this->_primaryKey." NOT IN (".VSString::implode(",",$filters['ignore_ids']).")";
        }

        $order = "";
         // Default sorting
        $order = "ORDER BY a." . $this->_fieldPrefix.'order DESC,'.$this->_primaryKey . " DESC";
        if(VSRequest::get('sort'))
            $order = "ORDER BY a.".$this->_fieldPrefix.VSRequest::get('sort').' '.VSRequest::get('order');
      
         $limit = VSSetting::s('elearning_lession_admin_limit', 15);
         if(!empty($filters['limit'])) $limit = $filters['limit'];

        $paging = false;
        if(!empty($filters['paging'])) $paging = $filters['paging'];

        if(!empty($condition))
            $sql .= "WHERE ".VSString::implode(" AND ", $condition);

        $sql.=" ".$order;

        $data = $this->getPagingByCustomSQL($sql,$limit,$paging);
        $lessons = $this->parseEntities($data);

        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");
        $categoryObjectModel->loadCategoriesForItems($lessons, $categories);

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
