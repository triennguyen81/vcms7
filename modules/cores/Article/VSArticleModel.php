<?php
/**
 * Class VSArticleModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSArticleModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'articles';
    protected $_primaryKey     = 'articles_id';
    protected $_fieldPrefix    = 'articles_';

    protected $_categoryObjectTable  = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    protected $_tableObject  = TABLE_PREFIX . 'articles_objects';
    protected $_objectPrefix = 'articles_objects_';

    protected $_useCategory = true;

    /**
     * Flag to do virtual filter or not.
     * @var boolean
     */
    public $virtualFilter = true;

    /**
     * For product suggestion.
     * @param  string  $keyword
     * @param  string  $ignoreIds
     * @param  integer $limit
     * @return array - List of VSArticleEntity
     */
    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $conditions = [];
        $conditions[] = $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%');
        $conditions[] = $this->_fieldPrefix.'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql  = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function migrate($moduleClass = '', $articleIds = array())
    {
        if (empty($moduleClass) || empty($articleIds)) {
            throw new VSException('Module rỗng hoặc không có danh sách bài viết để di chuyển', 'article_migrate_empty');
        }

        $count = 0;
        foreach ($articleIds as $id) {
            $result = $this->update(
                array($this->_fieldPrefix . 'virtual' => $moduleClass),
                array($this->_primaryKey => $id)
            );

            if ($result === false) {
                throw new VSException('Có lỗi xảy ra trong quá trình chuyển bài viết', 'article_migrate_error');
            }

            $count++;
        }

        return $count;
    }

    /**
     * Get related articles of an object.
     * @param  mixed  $object   - String of object name or instance of object.
     * @param  integer $objectId
     * @return array - List of VSArticleEntity
     */
    public function getRelatedArticles($object = null, $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSExeption(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
        'LEFT JOIN ' . $this->_tableObject . ' o ' .
        'ON a.' . $this->_primaryKey . '=o.' . $this->_objectPrefix . 'article_id ' .
        'WHERE o.' . $this->_objectPrefix . 'object_type=? ' .
        'AND o.' . $this->_objectPrefix . 'object_id=? ' .
        'ORDER BY a.' . $this->_fieldPrefix . 'published_at DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql, array($moduleName, $objectId));

        $articles = $this->parseEntities($data);

        return $articles;
    }

    /**
     * Delete related products with specified list of id of an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId   - Id of object that has related products.
     * @param  array   $productIds - List of related product's id to delete.
     * @return boolean             - Result of deleting.
     */
    public function deleteRelated($object = null, $objectId = 0, $articleIds = array())
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        $sql = 'DELETE FROM ' . $this->_tableObject . ' ' .
        'WHERE ' . $this->_objectPrefix . 'object_type=? ' .
        'AND ' . $this->_objectPrefix . 'object_id=? ';

        if (!empty($articleIds)) {
            $sql .= 'AND ' . $this->_objectPrefix . 'article_id IN (' . VSString::implode(',', $articleIds) . ')';
        }

        $result = $this->query($sql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }

    /**
     * Overwite edit method of parent.
     * @param  integer $itemId - Item id to edit.
     * @param  array   $data   - Data to update.
     * @return boolean
     * @author BabyWolf (Tony Nguyen)
     */
    public function edit($itemId = 0, $data = array())
    {
        $itemId = intval($itemId);

        // Check if modified slug duplicated with others
        $slug = $data['slug'] = VSString::slugify($data['slug']);
        if ($this->__hasSlug($slug, $itemId)) {
            $data['slug'] = VSPath::getInstance()->doSlug($slug);
        }

        if (!empty($data['publish'])) {
            $inputDatetime = $data['start_date'] . ' ' . $data['hour'] . ':' . $data['minute'] . ':00';
            $datetime      = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
            $data['published_at'] = $datetime;
        }

        parent::edit($itemId, $data);

        /*if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0) && VSModule::checkInstall('Product')
        && !empty($data['product_ids'])) {
        $modelProduct = VSModel::load('Product');
        $modelProduct->addToObject('Article', $itemId, $data['product_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
        && !empty($data['article_ids'])) {
        $this->addToObject('Article', $itemId, $data['article_ids']);
        }*/

        return true;
    }

    /**
     * This is a hook function called in parent model for edit process.
     * @see VSModelBackend::edit()
     */
    protected function _editHookProcess($itemId, $data = array())
    {
        if (isset($data['article_tags'])) {
            $this->__addTags($itemId, $data['article_tags']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0) && VSModule::checkInstall('Product')
            && !empty($data['product_ids'])) {
            $modelProduct = VSModel::load('Product');
            $modelProduct->addToObject('Article', $itemId, $data['product_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
            && !empty($data['article_ids'])) {
            $this->addToObject('Article', $itemId, $data['article_ids']);
        }
    }

    /**
     * Add tags to article.
     * @param  integer $itemId - Article id to add.
     * @param  string  $tags   - Tag string separated by comma.
     * @author BabyWolf (Tony Nguyen)
     */
    private function __addTags($itemId = 0, $tags = array())
    {
        if (empty($itemId) && empty($tags)) {
            return;
        }

        // Adding tags
        $tagModel = VSModel::load('Tag');
        $tagModel->addTags($this, $itemId, $tags);
    }

    private function __hasSlug($slug = '', $ignoreId = 0)
    {
        if (empty($slug)) {
            throw new VSException(__METHOD__ . ' - Slug cannot be empty to check.');
        }

        $result = $this->count(
            $this->_fieldPrefix . 'slug=' . $this->doQuote($slug) .
            (empty($ignoreId) ? '' : ' AND ' . $this->_primaryKey . '<>' . intval($ignoreId))
        );

        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = array())
    {
        // Make sure slug won't be duplicated when user input manually
        $data['slug'] = VSPath::getInstance()->doSlug($data['slug']);
        // Determine author
        $posterId          = VSAdmin::getInstance()->getAuthenticated()->getId();
        $data['author_id'] = intval($posterId);
        // Proccess publishing time
        if (empty($data['publish'])) {
            $datetime = date('Y-m-d H:i:s', time());
        } else {
            $inputDatetime = $data['start_date'] . ' ' . $data['hour'] . ':' . $data['minute'] . ':00';
            $datetime      = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }

        $data['published_at'] = $datetime;
        $data['lang']         = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $itemId = parent::add($data);

        if (!empty($data['article_tags'])) {
            $this->__addTags($itemId, $data['article_tags']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0) && VSModule::checkInstall('Product')
            && !empty($data['product_ids'])) {
            $modelProduct = VSModel::load('Product');
            $modelProduct->addToObject('Article', $itemId, $data['product_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
            && !empty($data['article_ids'])) {
            $this->addToObject('Article', $itemId, $data['article_ids']);
        }

        return $itemId;
    }

    /**
     * Add list of products to an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $itemId     - Object id.
     * @param  array   $productIds - List id of products.
     */
    public function addToObject($object = null, $objectId = 0, $articleIds = array())
    {
        // No need to do anything if there is no id.
        if (empty($articleIds)) {
            return;
        }

        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        // Beginning transaction
        $this->start();

        // Start building mass insert query
        $data = array(
            $this->_objectPrefix . 'object_id'   => $objectId,
            $this->_objectPrefix . 'object_type' => $moduleName,
        );

        $arrValues = $arrBind = array();
        foreach ($articleIds as $articleId) {
            $data[$this->_objectPrefix . 'article_id'] = intval($articleId);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add article to object error. SQL: ' . $insertSql);
        }

        if ($this->_noCommit === false) {
            $this->end();
        }

        return true;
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
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function search($title = '', $columns = array(), $extra = array())
    {
        $result = array();
        // Adding language filter to extra conditions
        $languageCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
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
            $conditions['lang'] = $languageCode;

            if (isset($extra['author'])) {
                $conditions['author_id'] = $extra['author'];
            }

            if (isset($extra['from'])) {
                $conditions['published_at >='] = $from;
            }

            if (isset($extra['to'])) {
                $conditions['published_at <='] = $to;
            }

            // Just for expanding search and ignore virtual module filter
            if (isset($extra['virtual'])) {
                $conditions['virtual'] = $extra['virtual'];
            }

            $result = parent::search($title, $columns, $conditions);
        } else {
            if (empty($extra['author']) && empty($extra['from']) && empty($extra['to'])) {
                throw new VSException(
                    'Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết',
                    'article_filter_empty'
                );
            }

            $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' .
            $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) . ' ';

            if ($this->_entity->hasField('virtual')) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'virtual=' . $this->doQuote(VSRequest::vs(0)) . ' ';
            }

            if (!empty($extra['from'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'published_at>=' . $this->doQuote($from) . ' ';
            }

            if (!empty($extra['to'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'published_at<=' . $this->doQuote($to) . ' ';
            }

            if (isset($extra['author'])) {
                $sql .= 'AND ' . $this->_fieldPrefix . 'author_id=' . $extra['author'] . ' ';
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
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $requestModule       = VSRequest::vs(0);
            $categories          = array();
            if (!empty($requestModule)) {
                $categories = $modelCategory->getByModule($requestModule);
            }
            $modelCategoryObject->mapItems($items, $categories);
        }

        return $items;
    }

    public function getRecent()
    {
        $where = array(
            $this->_fieldPrefix . 'lang'   => VSLanguageBackend::getInstance()->getContentLanguage()->getCode(),
            $this->_fieldPrefix . 'status' => 1,
        );

        $data     = $this->get(array(), $where, 'ORDER BY ' . $this->_fieldPrefix . 'created_at DESC LIMIT 0,15');
        $articles = $this->parseEntities($data);

        return $articles;
    }

    public function getAll($filters = array())
    {
        if (isset($filters['category'])) {
            if (is_numeric($filters['category'])) {
                return $this->getByCategory($filters['category']);
            }
        }

        $isSearch = false;
        $sql      = 'SELECT a.* FROM ' . $this->_tableName . ' a ';
        // Get categories
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        /**
         * Determine condition
         */
        $condition   = array();
        $condition[] = 'a.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        // Get modules category
        // Identify request module
        $requestModule = VSRequest::vs(0);
        if (!empty($filters['module'])) {
            $requestModule = $filters['module'];
        }

        $categories = array();
        if (!empty($requestModule)) {
            $categories = $modelCategory->getByModule($requestModule);
        }

        // Virtual filter
        // Custom filter
        if ($this->virtualFilter && !empty($requestModule) && $this->_entity->hasField('virtual')) {
            $condition[] = 'a.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote($requestModule);
        }

        if (!empty($filters['ignore_ids'])) {
            $condition[] = 'a.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if (!empty($filters['author'])) {
            $condition[] = 'a.' . $this->_fieldPrefix . 'author_id=' . intval($filters['author']);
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
                $order = 'ORDER BY ' . $this->_buildSortQuery($filters['sort']);
            }
        }

        $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $sql .= 'WHERE ' . VSString::implode(' AND ', $condition) . ' ' . $order;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $articles = $this->parseEntities($data);

        $modelCategoryObject->mapItems($articles, $categories);

        return $articles;
    }

    public function getByCategory($categoryId = 0, $paging = true)
    {
        $modelCategory       = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $requestModule = VSRequest::vs(0);
        $categories    = array();
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $categories = $modelCategory->getByModule($requestModule);
        }

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_categoryObjectTable . ' co
            ON co.' . $this->_categoryObjectPrefix . 'object_id = a.' . $this->_primaryKey . '
            AND co.' . $this->_categoryObjectPrefix . 'object_type =' . $this->doQuote('Article') . '
            WHERE co.' . $this->_categoryObjectPrefix . 'category_id =' . intval($categoryId) . '
            ORDER BY a.' . $this->_fieldPrefix . 'order DESC,a.' . $this->_fieldPrefix . 'published_at DESC';

        $data     = $this->getPagingByCustomSQL($sql, null, $paging);
        $articles = array();

        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $articles[$item->getId()] = $item;
        }

        $modelCategoryObject->mapItems($articles, $categories);

        return $articles;
    }

    /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $article = parent::getItem($itemId, $reload);

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0)
            && VSModule::checkInstall('Product')) {
            $modelProduct = VSModel::load('Product');
            $products     = $modelProduct->getRelatedProducts('Article', $article->getId());
            $article->addProducts($products);
            // Get product images
            VSFileHandler::requestFeatured('Article', VSArray::keys($article->products()));
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)) {
            $articles = $this->getRelatedArticles('Article', $article->getId());
            $article->addArticles($articles);
            // Get article images
            VSFileHandler::requestFeatured('Article', VSArray::keys($article->articles()));
        }

        return $article;
    }

    public function countByStatus($status = null)
    {
        $condition = "";
        if (null !== $status) {
            $condition = $this->_fieldPrefix . 'status=' . intval($status);
        }

        return $this->count($condition);

    }
}
