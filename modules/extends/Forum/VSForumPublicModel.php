<?php
class VSForumPublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'topics';
    protected $_primaryKey     = 'topics_id';
    protected $_fieldPrefix    = 'topics_';

    protected $_tableCategory = TABLE_PREFIX.'categories_objects';
    protected $_categoryPrefix = 'categories_objects_';

    protected $_coTableName      = TABLE_PREFIX . 'comments';     
    protected $_coPrefix    = 'comments_';

    /**
     * GetInstance
     * @return $__instance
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

    public function getByCategoryIds($ids = array(), $filters = array())
    {
        if (empty($ids)) {
            VSDebug::logError('Get topics by category in public error: category id is empty.');
            return array();
        }

        $limit = 12;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        }

        $loadCategory = false;
        if (!empty($filters['load_category'])) {
            $loadCategory = $filters['load_category'];
            unset($filters['load_category']);
        }

        $sql = "SELECT t.* FROM " . $this->_tableName . " t" .
        " LEFT JOIN " . $this->_tableCategory . " co" .
        " ON co." . $this->_categoryPrefix . "item_id = t." . $this->_primaryKey;

        $condition   = array();
        $condition[] = "t.".$this->_fieldPrefix."status=1 AND co." . $this->_categoryPrefix . "object_type = " . $this->doQuote('Forum') .
        " AND co." . $this->_categoryPrefix . "categories_id IN (" . VSString::implode(",", $ids) . ")";

        if (!empty($filters['ignore_ids'])) {
            $condition[] = "AND t." . $this->_primaryKey . " NOT IN(" . VSString::implode(",", $filters['ignore_ids']) . ")";
            unset($filters['ignore_ids']);
        }

        $sql .= " WHERE " . VSString::implode(" AND ", $condition) .
        " GROUP BY t." . $this->_primaryKey;
        // Ordering
        if (empty($filters['sort'])) {
            $sql .= " ORDER BY " . $this->_fieldPrefix . "updated_at DESC," . $this->_primaryKey . " DESC";
        } else {
            $sql .= " " . $this->_buildSortQuery($filters['sort']);
        }

        $data     = $this->getPagingByCustomSQL($sql, $limit);
        $topics = $this->parseEntities($data);

        // Load categories for products
        if ($loadCategory) {
            $categoryModel       = VSModel::getInstance()->load('Category');
            $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");
            $categoryObjectModel->loadCategoriesForItems($topics, $categoryModel->getModuleCategories($this));
        }
        return $topics;
    }
}
