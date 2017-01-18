<?php
/**
 * Class VSArticleModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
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
    protected $_categoryObjectPrefix = "categories_objects_";

    protected $_dataTableName   = TABLE_PREFIX . 'article_data';
    protected $_dataFieldPrefix = 'article_data_';

    protected $_tableObject = TABLE_PREFIX.'articles_objects';
    protected $_objectPrefix = 'articles_objects_';

    private $__lang;
    protected $_entityHasParents = true;

    /**
     * Get related articles of an object.
     * @param  mixed  $object   - String of object name or instance of object.
     * @param  integer $objectId
     * @return array - List of VSArticleEntity
     */
    public function getRelatedArticles($object = null, $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSExeption(__METHOD__ . " - Object or object id is empty");
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "LEFT JOIN " . $this->_tableObject . " o " .
        "ON a." . $this->_primaryKey . "=o." . $this->_objectPrefix . "article_id " .
        "WHERE o." . $this->_objectPrefix . "object_type=? " .
        "AND o." . $this->_objectPrefix . "object_id=? " .
        "ORDER BY a." . $this->_fieldPrefix . "published_at DESC," . $this->_primaryKey . " DESC";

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
    public function deleteRelated($object = null, $objectId = 0, $articleIds = array()) {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        $sql = "DELETE FROM " . $this->_tableObject . " " .
        "WHERE " . $this->_objectPrefix . "object_type=? " .
        "AND " . $this->_objectPrefix . "object_id=? ";

        if (!empty($articleIds)) {
            $sql .= "AND " . $this->_objectPrefix . "article_id IN (" . VSString::implode(",", $articleIds) . ")";
        }

        $result = $this->query($sql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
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
        $this->_noCommit = true;
        $itemId          = intval($itemId);

        $this->start();
        // Check if modified slug duplicated with others
        $slug = $data['slug'];
        if ($this->__hasSlug($slug, $itemId)) {
            $data['slug'] = VSPath::getInstance()->doSlug($slug);
        }

        if (!empty($data['publish'])) {
            $inputDatetime = $data['start_date'] . " " . $data['hour'] . ":" . $data['minute'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
            $data['published_at'] = $datetime;
        }

        parent::edit($itemId, $data);

        if (isset($data['article_tags'])) {
            $this->__addTags($itemId, $data['article_tags']);
        }

        $this->__updateData($itemId, $data);

        if(VSSetting::s(VSRequest::vs(0).'_has_related_product',0) && VSModule::checkInstall("Product")
        && !empty($data['product_ids'])) {
            $modelProduct = VSModel::getInstance()->load("Product");
            $modelProduct->addToObject('Article',$itemId,$data['product_ids']);
        }

        if(VSSetting::s(VSRequest::vs(0).'_has_related_article',0)
        && !empty($data['article_ids'])) {
            $this->addToObject('Article',$itemId,$data['article_ids']);
        }

        $this->end();

        return true;
    }

    /**
     * Add tags to article.
     * @param  integer $itemId - Article id to add.
     * @param  string  $tags   - Tag string separated by comma.
     * @author BabyWolf (Tony Nguyen)
     */
    private function __addTags($itemId = 0, $tags = "")
    {
        if (empty($tags)) {
            return;
        }

        // Adding tags
        $tagModel = VSModel::getInstance()->load('Tag');
        $tagModel->setNoCommit();
        $tagModel->addTags($this, $itemId, $tags);
    }

    /**
     * add data extension into article
     * @param  integer $articleId article id
     * @param  array   $data      array of data
     * @return void
     */
    private function __addData($articleId = 0, $data = array())
    {
        if (empty($articleId) || empty($data) || !is_array($data)) {
            return;
        }

        // Start building mass insert query
        $fields = array(
            $this->_dataFieldPrefix . 'articles_id' => intval($articleId),
        );
        $vlString = array();
        $values   = array();

        foreach ($data as $k => $v) {
            $arrTmp = explode('_', $k);
            if (count($arrTmp) > 1) {
                if ($arrTmp[0] == 'articledata' && !empty($arrTmp[1])) {
                    $fields[$this->_dataFieldPrefix . 'key']   = $arrTmp[1];
                    $fields[$this->_dataFieldPrefix . 'value'] = $v;
                    $values                                    = array_merge(array_values($fields), $values);
                    $vlString[]                                = '(?,?,?)';
                }
            }
        }

        if (empty($vlString)) {
            return;
        }

        $sql = 'INSERT INTO `' . $this->_dataTableName . '` (' . VSDatabase::getColumnString('', array_keys($fields)) . ') ' .
        'VALUES ' . implode(',', $vlString);

        try {
            $this->query($sql, $values);
        } catch (VSException $e) {
            VSDebug::logError(__CLASS__ . '::' . __METHOD__ . ' - ' . $e->message());
        }
    }

    /**
     * update data extension into article
     * @param  integer $articleId article id
     * @param  array   $data      array of data
     * @return void
     */
    private function __updateData($articleId = 0, $data = array())
    {
        if (empty($articleId) || empty($data) || !is_array($data)) {
            return;
        }

        $articleId = intval($articleId);

        foreach ($data as $k => $v) {
            $arrTmp = explode('_', $k);
            if (count($arrTmp) > 1) {
                if ($arrTmp[0] == 'articledata' && !empty($arrTmp[1])) {
                    try {
                        $this->update(
                            array($this->_dataFieldPrefix . 'value' => $v),
                            array(
                                $this->_dataFieldPrefix . 'articles_id' => $articleId,
                                $this->_dataFieldPrefix . 'key'         => $arrTmp[1],
                            ), '', $this->_dataTableName
                        );
                    } catch (VSException $e) {
                        VSDebug::logError(__CLASS__ . '::' . __METHOD__ . ' - ' . $e->message());
                    }
                }
            }
        }
    }

    private function __hasSlug($slug = "", $ignoreId = 0)
    {
        if (empty($slug)) {
            throw new VSException(__METHOD__ . " - Slug cannot be empty to check.");
        }

        $result = $this->count(
            $this->_fieldPrefix . 'slug=' . $this->doQuote($slug) .
            (empty($ignoreId) ? "" : " AND " . $this->_primaryKey . "<>" . intval($ignoreId))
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
        $this->_noCommit = true;
        parent::setNoCommit();

        $this->start();
        // Make sure slug won't be duplicated when user input manually
        $data['slug'] = VSPath::getInstance()->doSlug($data['slug']);
        // Determine author
        $posterId                                = VSAdmin::getInstance()->getAuthenticatedAdmin()->getId();
        $data['author_id'] = intval($posterId);
        // Proccess publishing time
        if (empty($data['publish'])) {
            $datetime = date("Y-m-d H:i:s", time());
        } else {
            $inputDatetime = $data['start_date'] . " " . $data['hour'] . ":" . $data['minute'] . ":00";
            $datetime      = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }

        $data['published_at'] = $datetime;
        $data['lang']         = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $itemId = parent::add($data);

        $this->__addTags($itemId, $data['article_tags']);
        $this->__addData($itemId, $data);

        if(VSSetting::s(VSRequest::vs(0).'_has_related_product',0) && VSModule::checkInstall("Product")
        && !empty($data['product_ids'])) {
            $modelProduct = VSModel::getInstance()->load("Product");
            $modelProduct->addToObject('Article',$itemId,$data['product_ids']);
        }

        if(VSSetting::s(VSRequest::vs(0).'_has_related_article',0)
        && !empty($data['article_ids'])) {
            $this->addToObject('Article',$itemId,$data['article_ids']);
        }

        $this->end();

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
            throw new VSException(__METHOD__ . " - Object or item id is empty.");
        }

        $moduleName = VSModule::parseModuleName($object);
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
            throw new VSException(__METHOD__ . " - Add article to object error. SQL: " . $insertSql);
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

    public function search($title = "", $columns = array(), $extra = array())
    {
        $result = array();
        // Adding language filter to extra conditions
        $languageCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        // Converting datetime input value
        if (isset($extra['from'])) {
            $from = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['from'] . ' 00:00:00');
        }

        if (isset($extra['to'])) {
            $to = VSDatetime::getDateTimeString(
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
                    "Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết",
                    'article_filter_empty'
                );
            }

            $sql = "SELECT * FROM " . $this->_tableName . " WHERE " .
            $this->_fieldPrefix . "lang=" . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) . " ";

            if ($this->_entity->hasField('virtual')) {
                $sql .= "AND " . $this->_fieldPrefix . 'virtual=' . $this->doQuote(VSRequest::vs(0)) . " ";
            }

            if (!empty($extra['from'])) {
                $sql .= "AND " . $this->_fieldPrefix . 'published_at>=' . $this->doQuote($from) . " ";
            }

            if (!empty($extra['to'])) {
                $sql .= "AND " . $this->_fieldPrefix . 'published_at<=' . $this->doQuote($to) . " ";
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

    public function getRecent()
    {
        $where = array(
            $this->_fieldPrefix . 'lang'   => VSLanguageBackend::getInstance()->getContentLanguage()->getCode(),
            $this->_fieldPrefix . 'status' => 1,
        );

        $data     = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,15');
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
        $sql = "SELECT a.* FROM ".$this->_tableName." a ";
        // Get categories
        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

        /**
         * Determine condition
         */
        $condition = array();
        $condition[] = "a.".$this->_fieldPrefix."lang=".$this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        // Get modules category
        $requestModule = VSRequest::vs(0);
        $categories    = array();
        if (!empty($requestModule)) {
            $categories = $categoryModel->getModuleCategories($requestModule);
        }

        // Virtual filter
        // Custom filter
        if(!empty($filters['module'])) {
            $condition[] = "a." . $this->_fieldPrefix . "virtual = " . $this->doQuote($filters['module']);
        }
        // Auto filter
        if ($this->_entity->hasField('virtual')
        && !empty($requestModule) && $this->virtualFilter) {
            $condition[] = "a." . $this->_fieldPrefix . "virtual = " . $this->doQuote($requestModule);
        }

        if(!empty($filters['ignore_ids'])) {
            $condition[] = "a.".$this->_primaryKey." NOT IN (".VSString::implode(",",$filters['ignore_ids']).")";
        }

        if(!empty($filters['author'])) {
            $condition[] = "a.".$this->_fieldPrefix."author_id=".intval($filters['author']);
        }

        /**
         * For sorting
         */
         $order = "";
         if($isSearch === false) {
             // Default sorting
             $order = "ORDER BY a." . $this->_fieldPrefix . "order DESC, a." . $this->_fieldPrefix . "published_at DESC";
             if (!empty($filters['sort'])) {
                 $order = $this->_buildSortQuery();
             }
         }

         $sql .= "WHERE ".VSString::implode(" AND ", $condition)." ".$order;
         $data = $this->getPagingByCustomSQL($sql);
        $articles = $this->parseEntities($data);

        // Add data extension
        if (!empty($articles)) {
            $sql = 'SELECT * FROM `' . $this->_dataTableName . '` ' .
            'WHERE ' . $this->_dataFieldPrefix . 'articles_id IN (' . implode(',', array_keys($articles)) . ')';
            $result = $this->query($sql);

            foreach ($result as $v) {
                $item = $articles[$v[$this->_dataFieldPrefix . 'articles_id']];
                $item->addData($v[$this->_dataFieldPrefix . 'key'], $v[$this->_dataFieldPrefix . 'value']);
                $this->_items[$item->getId()] = $articles[$item->getId()] = $item;
            }
        }

        $categoryObjectModel->loadCategoriesForItems($articles, $categories);

        return $articles;
    }

    public function getByCategory($id = 0)
    {
        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

        $requestModule = VSRequest::vs(0);
        $categories    = array();
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $categories = $categoryModel->getModuleCategories($requestModule);
        }

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "LEFT JOIN " . $this->_categoryObjectTable . " co " .
        "ON co." . $this->_categoryObjectPrefix . "item_id = a." . $this->_primaryKey . " " .
        "AND co." . $this->_categoryObjectPrefix . "object_type=" . $this->doQuote('Article') . " " .
        "WHERE co." . $this->_categoryObjectPrefix . "categories_id=" . intval($id) . ' ' .
        'ORDER BY a.' . $this->_fieldPrefix . 'order DESC,a.' . $this->_fieldPrefix . 'published_at DESC';

        $data     = $this->getPagingByCustomSQL($sql);
        $articles = array();

        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $articles[$item->getId()] = $item;
        }

        $categoryObjectModel->loadCategoriesForItems($articles, $categories);

        return $articles;
    }

    public function getItemByObject($requestModule = array(), $limit = 1)
    {
        $virtual = array();
        if (empty($requestModule)) {
            return;
        }
        foreach ($requestModule as $request) {
            $virtual[] = "'" . $request . "'";
        }
        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "status='1'" .
        " AND " . $this->_fieldPrefix . "virtual in (" . implode(',', $virtual) . ")" .
            " LIMIT 0," . $limit;
        $data     = $this->query($sql);
        $articles = array();
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $articles[$item->getId()]     = $item;
            $this->_items[$item->getId()] = $item;
        }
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
        $result = $this->get(
            array(),
            array($this->_dataFieldPrefix . 'articles_id' => $article->getId()),
            '', $this->_dataTableName
        );

        foreach ($result as $v) {
            $article->addData($v[$this->_dataFieldPrefix . 'key'], $v[$this->_dataFieldPrefix . 'value']);
        }

        if(VSSetting::s(VSRequest::vs(0).'_has_related_product',0)
        && VSModule::checkInstall("Product")) {
            $modelProduct = VSModel::getInstance()->load("Product");
            $products = $modelProduct->getRelatedProducts("Article",$article->getId());
            $article->addProducts($products);
        }

        if(VSSetting::s(VSRequest::vs(0).'_has_related_article',0)) {
            $articles = $this->getRelatedArticles("Article",$article->getId());
            $article->addArticles($articles);
        }

        return $article;
    }
}
