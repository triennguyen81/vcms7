<?php
class VSForumPublicModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'topics';
    protected $_primaryKey     = 'topics_id';
    protected $_fieldPrefix    = 'topics_';

    protected $_tableCategory = TABLE_PREFIX.'categories_objects';
    protected $_categoryPrefix = 'categories_objects_';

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

    public function getByUserId($userId=0){
        if (empty($userId)) {
            return false;
        }
       
        $sql = "SELECT t.* FROM " . $this->_tableName . " t" .
        " WHERE t.".$this->_fieldPrefix."user_create=".$userId.
        " ORDER BY " . $this->_fieldPrefix . "created_at DESC," . $this->_primaryKey . " DESC";
        $data     = $this->getPagingByCustomSQL($sql, 10);
        $topics = $this->parseEntities($data);
        return $topics;
    }

    public function deleteMulti($ids=array()){
        if(empty($ids))
            return false;

        $sql='DELETE FROM '.$this->_tableName.' '.
            'WHERE '.$this->_primaryKey.' in('.VSString::implode(",", $ids).')';

        $result = $this->query($sql,array($ids));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Update error. Query: " . $sql);
        }

        return true;
    }

    public function setMultiStatus($ids=array()){
        if(empty($ids))
            return false;

        $sql='UPDATE '.$this->_tableName.' '.
            'SET '.$this->_fieldPrefix.'status=1'.' '.
            'WHERE '.$this->_primaryKey.' in('.VSString::implode(",", $ids).')';

        $result = $this->query($sql,array($ids));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Update error. Query: " . $sql);
        }

        return true;
    }

    public function edit($itemId = 0, $data = array()){
        $itemId = intval($itemId);

        parent::edit($itemId, $data);
        
        return true;
    }

    public function add($data=array()){
        $this->_noCommit = true;
        parent::setNoCommit();

        $this->start();        

        $itemId = parent::add($data);        

        $this->end();

        return $itemId;
    }

    public function setSticky($itemId = 0, $sticky = 0){
        $item = $this->getItem($itemId);
        $data = array($this->_fieldPrefix . 'sticky' => $sticky);
        $item->init($data);

        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật trạng thái của đối tượng", 'global_update_item_status_error');
        }
        return true;
    }

    public function getByDisable($categories=array()){
        if (empty($categories)) {
            return array();
        }
       
        $sql = "SELECT t.* FROM " . $this->_tableName . " t" .
        " LEFT JOIN " . $this->_tableCategory . " co" .
        " ON co." . $this->_categoryPrefix . "item_id = t." . $this->_primaryKey.
        " WHERE t.".$this->_fieldPrefix."status=0 AND co." . $this->_categoryPrefix . "object_type = " . $this->doQuote('Forum') .
        " AND co." . $this->_categoryPrefix . "categories_id IN (" . VSString::implode(",", $categories) . ")";
        " ORDER BY " . $this->_fieldPrefix . "created_at DESC," . $this->_primaryKey . " DESC";
        $data     = $this->getPagingByCustomSQL($sql, 10);
        $topics = $this->parseEntities($data);
        return $topics;
    }

    public function countCategory($categoryId=0){
        if(!$categoryId)
            return;

        $sql="SELECT COUNT(*) FROM ".$this->_tableCategory.
            " WHERE ".$this->_categoryPrefix."categories_id=".$categoryId;
        $count= $this->query($sql);

        return $count[0]['COUNT(*)'];
    }

    /**
     * Load articles for each of categories.
     * @param  array  $categories - List of VSCategoryEntity.
     * @return array             - List of VSArticleEntity.
     */
    public function loadForCategories($categories = array(), $limit = 5)
    {
        if (empty($categories)) {
            return array();
        }

        $sql = array();
        foreach ($categories as $categoryId => $category) {
            $sql[] = "SELECT a.*,(" . $categoryId . ") as category_id FROM " . $this->_tableName . " a " .
            "LEFT JOIN " . $this->_tableCategory . " co " .
            "ON co." . $this->_categoryPrefix . "item_id=a." . $this->_primaryKey .
            " WHERE co." . $this->_categoryPrefix . "categories_id=" . $categoryId .
            " AND a.".$this->_fieldPrefix.'status>0'.
            " ORDER BY a." . $this->_fieldPrefix . "created_at DESC" .
                " LIMIT 0," . $limit;
        }
        $articleSQL = "SELECT l.* FROM (" . VSString::implode(" UNION ALL ", $sql, "(%s)") . ") AS l";
        $data       = $this->query($articleSQL);

        $topics = array();
        foreach ($data as $row) {
            $topic = $this->parseEntity($row);
            $categories[$row['category_id']]->addChild($topic);
            $topics[$topic->getId()] = $topic;
        }
        return $topics;
    }

    public function getByCategoryIds($ids = array(), $filters = array())
    {
        if (empty($ids)) {
            VSDebug::logError('Get topics by category in public error: category id is empty.');
            return array();
        }

        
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
            $sql .= " ORDER BY " .$this->_fieldPrefix.'sticky DESC,'. $this->_fieldPrefix . "created_at DESC";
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
