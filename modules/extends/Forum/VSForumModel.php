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
