<?php
/**
 * Class VSForumModel
 */

class VSForumModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'topics';
    protected $_primaryKey     = 'topics_id';
    protected $_fieldPrefix    = 'topics_';
    protected $_entityHasParents = true;
    
    protected $_categoryObjectTable = TABLE_PREFIX.'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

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
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($filters) {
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
         $topics  = $this->parseEntities($data);

         return $topics;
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
         " AND co." . $this->_categoryObjectPrefix . "object_type=" . $this->doQuote('Forum').
         " WHERE co." . $this->_categoryObjectPrefix . "categories_id=" . intval($id);

         $data     = $this->getPagingByCustomSQL($sql);
         $topics = $this->parseEntities($data);

         $categoryObjectModel->loadCategoriesForItems($topics, $categories);

         return $topics;
     }

    public function getCommentTopic($topicId){
        
        $sql = "SELECT * FROM vcms_comment_topics WHERE comment_topics_topics_id = $topicId ORDER BY comment_topics_created_at desc";
        
        $data     = $this->getPagingByCustomSQL($sql);
        $comment = $this->parseEntities($data);
        return $comment;
    }
}
