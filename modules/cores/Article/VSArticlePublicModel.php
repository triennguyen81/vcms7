<?php
/**
 * Class VSArticlePublicModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSStatus' . PHP_EXT;

class VSArticlePublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'articles';
    protected $_primaryKey = 'articles_id';
    protected $_fieldPrefix = 'articles_';

    protected $_tableCategory = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_tableObject = TABLE_PREFIX . 'articles_objects';
    protected $_objectPrefix = 'articles_objects_';

    protected $_tableAttributeObject = TABLE_PREFIX . 'attributes_objects';
    protected $_attributeObjectPrefix = 'attributes_objects_';
    protected $_tableAttributeGroupObject = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_attributeGroupObjectPrefix = 'attribute_groups_objects_';
    private $__virtualFilters = [];

    public function getByAuthor(VSProfileEntity $profile, $filters = []):array {
        $sql = 'SELECT * FROM '.$this->_tableName;
        
        $conditions = [
            $this->_fieldPrefix.'author_profile_id = '.$profile->getId().'
            AND '.$this->_fieldPrefix.'status > 0'
        ];
        
        if(!empty($filters['modules'])) {
            $modules = VSArray::removeNull($filters['modules']);
            $strModule = '';
            foreach($modules as $module) {
                $strModule .= $this->doQuote($module).',';
            }
            $strModule = trim($strModule, ',');
            
            if(!empty($strModule)) $conditions[] = $this->_fieldPrefix.'virtual IN ('.$strModule.')';
        }

        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        // Ordering
        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY '.$this->_fieldPrefix.'published_at DESC';
        } else {
            $sql .= ' '.$this->_buildSortQuery($filters['sort']);
        }
        
        $paging = true;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        return $this->parseEntities($data);
    }

    public function getRandomByCategory(VSCategoryEntity $category, $limit = 0)
    {
        // Get list of random article id
        $sql = 'SELECT ' . $this->_prefixCategory . 'object_id AS id FROM ' . $this->_tableCategory . '
            WHERE ' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Article') . '
                AND ' . $this->_prefixCategory . 'category_id = ' . $category->getId() . '
            ORDER BY RAND() LIMIT 0, ' . intval($limit);
        $data = $this->query($sql);

        if (empty($data)) {
            return [];
        }

        $ids = VSArray::flatten($data);
        if (empty($ids)) {
            return [];
        }

        return $this->getByIds($ids);
    }

    public function getCategoryRss(VSCategoryEntity $category, $limit = 0)
    {
        // Make default limit
        $limit = intval($limit);
        if (empty($limit)) {
            $limit = 20;
        }

        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $sql = 'SELECT * FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
            WHERE a.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($langCode) . '
            AND a.' . $this->_fieldPrefix . 'status = 1
            AND a.' . $this->_fieldPrefix . 'published_at <= ' . $this->doQuote(date('Y-m-d H:i:s')) . '
            AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Article') . '
            AND co.' . $this->_prefixCategory . 'category_id = ' . $category->getId() . '
            ORDER BY a.' . $this->_fieldPrefix . 'published_at DESC LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
    /**
     * Get products by an attribute value.
     * @param  VSAttributeEntity $attribute
     * @param  string  $attributeValue  - Value of attribute.
     * @param  array   $filters         - Data filters.
     * @return array - List of VSProductEntity.
     */
    public function getByAttributeValue(VSAttributeEntity $attribute, $attributeValue = '', $filters = [])
    {
        if (empty($attributeValue)) {
            throw new VSException(__METHOD__ . ' - Attribute value is empty');
        }

        $moduleName = 'Article';

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableAttributeObject . ' ao ON a.' . $this->_primaryKey . ' = ao.' . $this->_attributeObjectPrefix . 'object_id';

        $condition = [];
        // Main condition filter
        $condition[] = 'a.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode()) .
        ' AND a.' . $this->_fieldPrefix . 'status = 1 AND ao.' . $this->_attributeObjectPrefix . 'attribute_id = ' . $attribute->getId() .
        ' AND ao.' . $this->_attributeObjectPrefix . 'value = ' . $this->doQuote($attributeValue) .
        ' AND ao.' . $this->_attributeObjectPrefix . 'object_type = ' . $this->doQuote('Article');

        if (!empty($filters['module']) && $this->_entity->hasField('virtual')) {
            $condition[] = $this->_fieldPrefix . 'virtual=' . $this->doQuote($filters['module']);
        }

        // Attribute groups filter
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= 'LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_attributeGroupObjectPrefix . 'object_id = ao.' . $this->_attributeObjectPrefix . 'object_id ';

            $condition[] = $this->_attributeGroupObjectPrefix . 'group_id IN (' . VSString::implode(',', VSArray::parseInt($groupIds)) . ')';
            unset($filters['attribute_groups']);
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $condition);

        // Ordering
        if (empty($filters['sort'])) {
            $sql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'published_at DESC';
        } else {
            $sql .= $this->_buildSortQuery($filters['sort']);
        }

        $paging = true;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $articles = $this->parseEntities($data);

        return $articles;
    }

    /**
     * Get related articles of an object.
     * @param  mixed  $object   - String of object name or instance of object.
     * @param  integer $objectId
     * @return array - List of VSArticleEntity
     */
    public function getRelatedArticles($object = null, $filters = [])
    {
        if (empty($object)) {
            throw new VSExeption(__METHOD__ . ' - Object is empty');
        }

        $moduleName = VSModule::parseName($object);
        if (!is_object($object)) {
            if (empty($filters['object_id'])) {
                throw new VSException(__METHOD__ . ' - Object id is empty');
            }

            $objectId = intval($filters['object_id']);
        } else {
            $objectId = $object->getId();
        }

        $objectId = intval($objectId);

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableObject . ' o
                ON a.' . $this->_primaryKey . ' = o.' . $this->_objectPrefix . 'article_id';
        $status = '';
        if (is_null($this->admin)) {
            $status = ' a.' . $this->_fieldPrefix . 'status > 0 AND ';
        }
        $conditions = [];
        $conditions[] = $status .
        'o.' . $this->_objectPrefix . 'object_type = ' . $this->doQuote($moduleName) . '
            AND o.' . $this->_objectPrefix . 'object_id = ' . $objectId;

        if (!empty($filters['modules']) && $this->_entity->hasField('virtual')) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'virtual IN(' . VSString::implode(',', $filters['modules'], '\'%s\'') . ')';
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . '
            ORDER BY a.' . $this->_fieldPrefix . 'published_at DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql);

        $articles = $this->parseEntities($data);

        return $articles;
    }

    /**
     * Load related articles for multiple objects. All object in array must be in same object type.
     * @param array $objects
     * @return array - List of related articles.
     */
    public function loadRelatedArticles($objects = [], $sort = [])
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(current($objects));

        $sql = 'SELECT a.*,o.' . $this->_objectPrefix . 'object_id AS id FROM ' . $this->_tableName . ' a' .
        ' LEFT JOIN ' . $this->_tableObject . ' o' .
        ' ON a.' . $this->_primaryKey . '=o.' . $this->_objectPrefix . 'article_id' .
        ' WHERE a.' . $this->_fieldPrefix . 'status>0 AND o.' . $this->_objectPrefix . 'object_type=' . $this->doQuote($moduleName) .
        ' AND o.' . $this->_objectPrefix . 'object_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($objects))) . ')';

        /**
         * For sorting
         */
        // Default sorting
        $order = 'ORDER BY a.' . $this->_fieldPrefix . 'published_at DESC,' . $this->_primaryKey . ' DESC';
        if (!empty($sort)) {
            $order = $this->_buildSortQuery($sort);
        }

        $sql .= ' ' . $order;

        $data = $this->query($sql);
        $articles = [];
        foreach ($data as $row) {
            $article = $this->parseEntity($row);
            $objects[$row['id']]->addArticle($article);
            $articles[$article->getId()] = $article;
        }

        VSFileHandler::requestFeatured('Article', VSArray::keys($articles));
        
        return $articles;
    }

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
        $this->admin = VSAdmin::getAuthenticated();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Get article by a specified category. This also add article to category as children.
     * @param  VSCategoryEntity $category
     * @param  integer          $limit
     * @return array - List of VSArticleEntity
     */
    public function loadByCategory(VSCategoryEntity $category, $limit = 5)
    {
        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableCategory . ' co
            ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
            WHERE co.' . $this->_prefixCategory . 'category_id = ' . $category->getId() . ' AND a.status > 0
            ORDER BY a.' . $this->_fieldPrefix . 'published_at DESC LIMIT 0,' . $limit;
        $data = $this->query($sql);

        $articles = [];
        foreach ($data as $row) {
            $article = $this->parseEntity($row);
            $category->addChild($article);
            $articles[$article->getId()] = $article;
        }

        return $articles;
    }

    /**
     * Load articles for each of categories.
     * @param  array  $categories - List of VSCategoryEntity.
     * @return array             - List of loaded VSArticleEntity.
     */
    public function loadByCategories($categories = [], $filters = [])
    {
        if (empty($categories)) {
            return [];
        }

        // Limited
        $limit = 5;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $conditions = [];

        if (!empty($filters['status'])) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
        } else {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'status > 0';
        }

        $conditions[] = 'a.' . $this->_fieldPrefix . 'published_at <= '
        . $this->doQuote(VSDateTime::create()->format(VSDateTime::DB_DATETIME));

        $order = '';
        if (empty($filters['sort'])) {
            $order .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC, ' . $this->_fieldPrefix . 'published_at DESC';
        } else {
            $order .= ' ' . $this->_buildSortQuery($filters['sort']);
        }

        $sql = [];
        foreach ($categories as $categoryId => $category) {
            $conditions['category'] = 'co.' . $this->_prefixCategory . 'category_id = ' . $categoryId;
            $stringCondition = VSSTring::implode(' AND ', $conditions);

            $sql[] = 'SELECT a.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' a
                LEFT JOIN ' . $this->_tableCategory . ' co
                    ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
                WHERE ' . $stringCondition . $order . '
                LIMIT 0,' . $limit;
        }

        $orderMain = '';
        if (empty($filters['sort'])) {
            $orderMain .= ' ORDER BY l.' . $this->_fieldPrefix . 'order DESC, l.' . $this->_fieldPrefix . 'published_at DESC';
        } else {
            $orderMain .= ' ' . $this->_buildSortQuery($filters['sort'], 'l.');
        }

        $articleSQL = 'SELECT l.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS l ' . $orderMain;

        $data = $this->query($articleSQL);

        $articles = [];
        foreach ($data as $row) {
            $article = $this->parseEntity($row);
            $categories[$row['category_id']]->addChild($article);
            $articles[$article->getId()] = $article;
        }

        return $articles;
    }
    /**
     * Add categories to an article.
     * @param  VSArticleEntity $item
     */
    private function __addCategories(VSArticleEntity $article)
    {
        $moduleName = 'article';
        if ($this->_entity->hasField('virtual')) {
            $moduleName = $article->getVirtual();
        }

        if (!VSSetting::s($moduleName . '_show_categories', 0)) {
            return;
        }

        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $categories = $modelCategory->getByModule($moduleName);
        $modelCategoryObject->mapItems([$article->getId() => $article], $categories);
    }
    /**
     * Overwrite method of parent.
     * @param  integer $id - Id of article want to get.
     * @param boolean $reload - Flag to set get from array cache or database.
     * @return VSArticleEntity - Article entity object.
     */
    public function getItem($id = 0, $reload = false)
    {
        $item = parent::getItem($id, $reload);
        
        $message = '';
        if (time() < $item->unixTime()) {
            $message = $this->lang->t('article_earlier', 'Nội dung mà bạn đang muốn xem chưa đến thời gian xuất bản');
        }

        if (empty($message) && $item->getStatus() == 0) {
            $message = $this->lang->t('article_disabled', 'Nội dung này đang được ẩn bởi Quản trị viên');
        }

        if(!empty($message)) {
            if(!is_null($this->admin)) {
                VSAlert::setWarning($message.'. Bạn nhìn thấy nội dung này vì bạn đang đăng nhập tài khoản Quản trị viên.');
            }
            else {
                throw new VSException($message);
            }
        }

        $this->__addCategories($item);
        if (VSSetting::s(VSRequest::vs(0) . '_show_faqs', 0)) {
            $modelFAQs = VSModel::load('Faqs');
            $modelQuestion = VSModel::load($modelFAQs,'Question');
            $modelQuestion->loadByObject($item);
        }
        return $item;
    }

    public function virtualFilters($values = [])
    {
        // No filter if no virtual module using this module
        if (!$this->_entity->hasField('virtual')) {
            return $this;
        }

        $vValues = [];
        if (!is_array($values)) {
            $vValues[] = $values;
        } else {
            $vValues = $values;
        }

        $this->__virtualFilters = VSArray::unique(VSArray::merge($vValues, $this->__virtualFilters));

        return $this;
    }

    public function getRecent($limit = 0, $loadCategory = false, $ignoreIds = [], $paging = false)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('article_recent_limit', 15);
        }

        $filters = [
            'limit' => $limit,
            'load_category' => $loadCategory,
            'ignore_ids' => $ignoreIds,
            'paging' => $paging,
        ];

        if (!empty($this->__virtualFilters)) {
            $filters['modules'] = $this->__virtualFilters;
            $this->__virtualFilters = [];
        }

        $articles = $this->getAll($filters);

        return $articles;
    }

    /**
     * get items by lits id (with virutal filters)
     * @param  array   $ids      array of item id
     * @param  integer $pageSize number of records in each page, if this value equal zero then return all item (not paging)
     * @return array             array of item entity
     */
    public function getByIds($ids = [], $pageSize = 0)
    {
        $ids = VSArray::removeNull($ids);
        if (empty($ids)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_primaryKey . ' IN (' . implode(',', $ids) . ')';

        if (!empty($this->__virtualFilters) && $this->_entity->hasField('virtual')) {
            $sql .= ' AND ' . $this->_fieldPrefix . 'virtual IN (' . VSString::implode(',', $this->__virtualFilters, '\'%s\'') . ')';
        }

        if (empty($pageSize)) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $pageSize, true);
        }

        $items = $this->parseEntities($data);

        return $items;
    }

    /**
     * Get article by status.
     * @param  array $virtual           - list virtuals
     * @param  integer $limit        - Quantity of articles.
     * @param  integer $status        - Status of articles.
     * @return array of VSArticleEntity.
     * @author Spider (Thanh Tung) <tuananh@vietsol.net>
     */
    public function getByStatus($status = 1, $filters = [])
    {
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();

        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];
        // Virtual filter
        // Custom filter
        if (!empty($filters['modules']) && $this->_entity->hasField('virtual')) {
            $conditions[] = $this->_fieldPrefix . 'virtual IN (' . VSString::implode(',', $filters['modules'], '\'%s\'') . ')';
        }
        $conditions[] = $this->_fieldPrefix . 'lang = ' . $this->doQuote($langCode) . '
            AND ' . $this->_fieldPrefix . 'status = ' . intval($status) . '
            AND ' . $this->_fieldPrefix . 'published_at <= ' . $this->doQuote(date('Y-m-d H:i:s'));

        $order = ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'published_at DESC';
        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . $order;

        // Paging flag
        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        // Limited
        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $articles = $this->parseEntities($data);

        return $articles;
    }

    /**
     * Get article in same category of an article.
     * @param  integer $id           - Id of article want to get its siblings.
     * @param  boolean  $loadCategory - Load categories to articles or not.
     * @param  integer $limit        - Quantity of articles.
     * @return array of VSArticleEntity.
     */
    public function getSameCategory(VSArticleEntity $article, $filters = [])
    {
        if (empty($article->parentIds())) {
            return [];
        }

        return $this->getByCategories($article->parentIds(), $filters);
    }

    /**
     * Get article by list of categories.
     * @param  array  $ids - Id of categories.
     * @return array of VSArticleEntitty
     */
    public function getByCategories($ids = [], $filters = [])
    {
        if (empty($ids)) {
            throw new VSException(__METHOD__ . ' - No specified categories to get articles');
        }
        
        $objectType = empty($filters['object']) ? 'Article' : $filters['object'];
        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
        'LEFT JOIN ' . $this->_tableCategory . ' co ' .
        'ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote($objectType) . ' ' .
        'WHERE co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($ids)) . ') ' .
        'AND ' . $this->_fieldPrefix . 'published_at <= ' . $this->doQuote(date('Y-m-d H:i:s'));

        if (!empty($filters['ignore_id'])) {
            $sql .= ' AND a.' . $this->_primaryKey . ' != ' . intval($filters['ignore_id']);
        }

        if (!empty($filters['ignore_ids']) && VSArray::valid($filters['ignore_ids'])) {
            $sql .= ' AND a.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if (!empty($filters['status'])) {
            $sql .= ' AND a.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
        }
        else{
            $sql .= ' AND a.' . $this->_fieldPrefix . 'status > 0 ';
        }

        $sql .= ' GROUP BY a.' . $this->_primaryKey;

        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'published_at DESC';
        } else {
            $sql .= ' ' . $this->_buildSortQuery($filters['sort']);
        }

        if (empty($filters['limit'])) {
            $filters['limit'] = 12;
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }
        $data = $this->getPagingByCustomSQL($sql, $filters['limit'], $paging);
        $articles = [];

        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            $articles[$item->getId()] = $item;
        }

        if (isset($filters['load_category']) && !empty($articles)) {
            $modelCategory = VSModel::load('Category');
            // Identify module name
            $firstArticle = VSArray::first($articles);
            if ($this->_entity->hasField('virtual')) {
                $moduleName = $firstArticle->getVirtual();
            } else {
                $moduleName = $firstArticle->getModuleName();
            }

            // Get categories and map them
            $categories = $modelCategory->getByModule($moduleName);
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($articles, $categories);
        }

        return $articles;
    }

    public function getFirst($module)
    {
        $module = VSString::alphaNumeric($module);
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $arrWhere = array(
            $this->_fieldPrefix . 'status' => 1,
            $this->_fieldPrefix . 'lang' => $langCode,
        );

        if ($this->_entity->hasField('virtual')) {
            $arrWhere[$this->_fieldPrefix . 'virtual'] = $module;
        }

        $result = $this->get(
            [$this->_primaryKey],
            $arrWhere,
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_fieldPrefix . 'published_at DESC LIMIT 0,1'
        );
        // ddd($arrWhere, $result);
        if (isset($result[0][$this->_primaryKey]) && !empty($result[0][$this->_primaryKey])) {
            return $this->getItem($result[0][$this->_primaryKey]);
        }

        return false;
    }

    public function searchTitle($keyword = '', $extra = [])
    {
        $filters = array(
            'status >=' => 1,
            'lang' => VSLanguagePublic::getInstance()->getLanguage()->getCode(),
        );

        $filters = VSArray::merge($filters, $extra);

        if (VSSetting::s(VSRequest::vs(0) . '_public_search_intro', 0)) {
            $filters['like_columns'][] = 'intro';
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_search_content', 0)) {
            $filters['like_columns'][] = 'content';
        }

        return $this->search($keyword, ['title'], $filters);
    }

    public function getAll($filters = [])
    {
        $isSearch = false;
        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ';

        /**
         * Determine condition
         */
        $conditions = [];
        if (!empty($filters['search'])) {
            $keyword = VSString::unicodeAlphaNumeric($filters['search']);
            $kwLimit = VSSetting::s('article_search_keyword_limit', 3);
            $noSpace = str_replace(' ', '', $keyword);

            if (strlen($noSpace) < $kwLimit) {
                throw new VSException(
                    'Từ khoá tìm kiếm phải có ít nhất %d ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                    'article_search_keyword_length_error', $kwLimit
                );
            }

            if (VSSetting::s('article_search_fulltext', 1)) {
                $conditions[] = 'MATCH(a.' . $this->_fieldPrefix . 'title) AGAINST(' . $this->doQuote($keyword) . ' IN NATURAL LANGUAGE MODE) ';
            } else {
                $conditions[] = 'a.' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%');
            }

            $isSearch = true;
        }
        // Virtual filter
        // Custom filter
        if (!empty($filters['modules']) && $this->_entity->hasField('virtual')) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'virtual IN (' . VSString::implode(',', $filters['modules'], '\'%s\'') . ')';
        }

        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $conditions[] = 'a.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($langCode) . '
            AND a.' . $this->_fieldPrefix . 'published_at <= ' . $this->doQuote(VSDateTime::create()->format(VSDateTime::DB_DATETIME));

        if (!empty($filters['date'])) {
            $conditions[] = 'DATE(a.' . $this->_fieldPrefix . 'published_at) = ' . $this->doQuote($filters['date']);
        }

        // Get request module
        $requestModule = VSRequest::vs(0);

        if(!empty($filters['status'])) {
            $status = intval($filters['status']);
            if($status < 1) $status = 1;
            $conditions[] = 'a.' . $this->_fieldPrefix . 'status = '.$status;
        }
        else {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'status > 0';
        }

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = 'a.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if (!empty($filters['author'])) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'author_id=' . intval($filters['author']);
        }

        if (!empty($filters['other'])) {
            foreach ($filters['other'] as $field => $value) {
                $conditions[] = 'a.' . $this->_fieldPrefix . $field . $value;
            }
        }

        $needCategoryJoin = false;
        if (!empty($filters['category_ids'])) {
            $conditions[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($filters['category_ids'])) . ')';
            $needCategoryJoin = true;
        }

        /**
         * For sorting
         */
         $order = '';
         if ($isSearch === false) {
             // Default sorting
             $orderSetting = 'published_at';
             if (!empty(VSRequest::vs(0))) {
                 $orderSetting = VSSetting::s(VSRequest::vs(0) . '_order_by', 'published_at');
             }
 
             $order = 'ORDER BY a.' . $this->_fieldPrefix . $orderSetting . ' DESC';
             if (isset($filters['sort'])) {
                 $filters['sort'] = VSArray::removeNull($filters['sort']);
             }
 
             if (!empty($filters['sort'])) {
                 $order = $this->_buildSortQuery($filters['sort']);
             }
         }

        if ($needCategoryJoin) {
            $sql .= 'LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
                AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Article');
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . ' ' . $order;
        // Paging flag
        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        // Limited
        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        $articles = $this->parseEntities($data);

        if (!empty($filters['load_category'])) {
            $categories = [];
            // Get categories
            $modelCategory = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');

            if (!empty($requestModule)) {
                $categories = $modelCategory->getByModule($requestModule);
            } elseif (VSString::valid($filters['load_category'])) {
                $categories = $modelCategory->getByModule($filters['load_category']);
            }

            $modelCategoryObject->mapItems($articles, $categories);
        }

        return $articles;
    }

    public function getForSiteMap()
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;
        $status = '';
        if (is_null($this->admin)) {
            $status = $this->_fieldPrefix . 'status > 0  AND ';
        }
        $conditions = [];
        if (!empty(VSSetting::s('article_sitemap_ignore_modules', ''))) {
            $ignoreModules = explode(',', VSSetting::s('article_sitemap_ignore_modules', ''));
            $conditions[] .= $this->_fieldPrefix . 'virtual NOT IN (' . VSString::implode(',', $ignoreModules, '\'%s\'') . ')';
        }

        $conditions[] = $status . $this->_fieldPrefix . 'published_at <= NOW()' .
        ' AND ' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode());

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
}
