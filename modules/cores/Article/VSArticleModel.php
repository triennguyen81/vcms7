<?php
/**
 * Class VSArticleModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSStatus' . PHP_EXT;

class VSArticleModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'articles';
    protected $_primaryKey = 'articles_id';
    protected $_fieldPrefix = 'articles_';

    protected $_categoryObjectTable = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    protected $_tableObject = TABLE_PREFIX . 'articles_objects';
    protected $_objectPrefix = 'articles_objects_';

    protected $_useCategory = true;

    public $modelProfile = null;
    /**
     * Flag to do virtual filter or not.
     * @var boolean
     */
    public $virtualFilter = true;

    public function getByTitle($title = '')
    {
        $data = $this->first([], [
            $this->_fieldPrefix . 'title' => $title,
        ]);

        if (empty($data)) {
            return null;
        }

        return $this->parseEntity($data);
    }

    public function getBySlug($slug = '')
    {
        $data = $this->first([], [
            $this->_fieldPrefix . 'slug' => $slug,
        ]);

        if (empty($data)) {
            return null;
        }

        return $this->parseEntity($data);
    }

    /**
     * Replace all content.
     * @param  string $from
     * @param  string $to
     * @return integer - Number of articles affected.
     */
    public function replace($from = '', $to = '')
    {
        if (empty($from)) {
            throw new VSException('Bạn chưa nhập vào nội dung cần thay thế', 'article_replace_empty_from');
        }

        $sql = 'UPDATE ' . $this->_tableName . '
            SET ' . $this->_fieldPrefix . 'content = REPLACE('
        . $this->_fieldPrefix . 'content,?,?)';
        $result = $this->query($sql, [$from, $to]);

        return $result;
    }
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
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function migrateAll($fromClass = '', $toClass = '')
    {
        if (empty($fromClass) || empty($toClass)) {
            throw new VSException('Không thể di chuyển module rỗng', 'article_migrate_all_empty');
        }

        $result = $this->update(
            [$this->_fieldPrefix . 'virtual' => $toClass],
            [$this->_fieldPrefix . 'virtual' => $fromClass]
        );

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình chuyển bài viết', 'article_migrate_error');
        }

        return $result;
    }

    public function migrate($moduleClass = '', $articleIds = [])
    {
        if (empty($moduleClass) || empty($articleIds)) {
            throw new VSException('Module rỗng hoặc không có danh sách bài viết để di chuyển', 'article_migrate_empty');
        }

        $count = 0;
        foreach ($articleIds as $id) {
            $result = $this->update(
                [$this->_fieldPrefix . 'virtual' => $moduleClass],
                [$this->_primaryKey => $id]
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
        $objectId = intval($objectId);

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
        'LEFT JOIN ' . $this->_tableObject . ' o ' .
        'ON a.' . $this->_primaryKey . '=o.' . $this->_objectPrefix . 'article_id ' .
        'WHERE o.' . $this->_objectPrefix . 'object_type=? ' .
        'AND o.' . $this->_objectPrefix . 'object_id=? ' .
        'ORDER BY a.' . $this->_fieldPrefix . 'published_at DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql, [$moduleName, $objectId]);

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
    public function deleteRelated($object = null, $objectId = 0, $articleIds = [])
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);

        $sql = 'DELETE FROM ' . $this->_tableObject . '
            WHERE ' . $this->_objectPrefix . 'object_type = ?
            AND ' . $this->_objectPrefix . 'object_id = ?';

        if (!empty($articleIds)) {
            $sql .= ' AND ' . $this->_objectPrefix . 'article_id IN (' . VSString::implode(',', VSArray::parseInt($articleIds)) . ')';
        }

        $result = $this->query($sql, [$moduleName, $objectId]);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
        }

        return true;
    }

    /**
     * Overwite edit method of parent.
     * @param  integer $itemId - Item id to edit.
     * @param  array   $data   - Data to update.
     * @return boolean
     */
    public function edit($itemId = 0, $data = [], $options = [])
    {
        $itemId = intval($itemId);

        // Check if modified slug duplicated with others
        $slug = $data['slug'] = VSString::slugify($data['slug']);
        if ($this->__hasSlug($slug, $itemId)) {
            $data['slug'] = VSPath::getInstance()->doSlug($slug);
        }

        if (!empty($data['publish'])) {
            // If user choose publish time but won't choose date, get current date
            if (empty($data['start_date'])) {
                $data['start_date'] = VSDateTime::create()->format('d/m/Y');
            }

            $inputDatetime = $data['start_date'] . ' ' . $data['hour'] . ':' . $data['minute'] . ':00';
            $datetime = VSDateTime::createFromFormat(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
            $data['published_at'] = $datetime->format(VSDateTime::DB_DATETIME);
        }

        $article = parent::edit($itemId, $data, $options);

        return $article;
    }

    /**
     * This is a hook function called in parent model for edit process.
     * @see VSModelBackend::edit()
     */
    protected function _editHookProcess($itemId, $data = [])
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
    private function __addTags($itemId = 0, $tags = [])
    {
        if (empty($itemId) && empty($tags)) {
            return;
        }

        // Adding tags
        $modelTag = VSModel::load('Tag');
        $modelTag->save($this, $itemId, $tags);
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
    public function add($data = [], $options = [])
    {
        // Make sure slug won't be duplicated when user input manually
        $data['slug'] = VSPath::getInstance()->doSlug($data['slug']);
        $data['author_id'] = VSAdmin::getAuthenticated()->getId();

        // Determine author
        if (empty(VSSetting::s(VSRequest::vs(0) . '_allow_edit_profile'))) {
            // Auto load current login admin profile
            $data['author_profile_id'] = $this->modelProfile->loadByAdmin(VSAdmin::getAuthenticated(), true)->getId();
        }

        // Proccess publishing time
        if (empty($data['publish'])) {
            $datetime = VSDateTime::create();
        } else {
            // If user choose publish time but won't choose date, get current date
            if (empty($data['start_date'])) {
                $data['start_date'] = VSDateTime::create()->format('d/m/Y');
            }

            $inputDatetime = $data['start_date'] . ' ' . $data['hour'] . ':' . $data['minute'] . ':00';
            $datetime = VSDateTime::createFromFormat(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $inputDatetime);
        }

        $data['published_at'] = $datetime->format(VSDateTime::DB_DATETIME);
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $itemId = parent::add($data, $options);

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
        if (VSSetting::s(VSRequest::vs(0) . '_show_faqs', 0)
            && !empty($data['faqs_id'])) {
            $this->addToObject('FAQs', $itemId, $data['faqs_id']);
        }
        return $itemId;
    }

    /**
     * Add list of products to an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId     - Object id.
     * @param  array   $articleIds - List id of products.
     */
    public function addToObject($object = null, $objectId = 0, $articleIds = [])
    {
        // No need to do anything if there is no id.
        if (empty($articleIds)) {
            return;
        }
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);

        // Start building mass insert query
        $data = array(
            $this->_objectPrefix . 'object_id' => $objectId,
            $this->_objectPrefix . 'object_type' => $moduleName,
        );

        $arrValues = $arrBind = [];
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
            throw new VSException(__METHOD__ . ' - Add article to object error. SQL: ' . $insertSql);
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
        $this->_entity = VSEntity::load($this);

        if (VSModule::checkInstall('Profile')) {
            $this->modelProfile = VSModel::load('Profile');
        }

    }

    public function search($title = '', $cateIds = [], $extra = [])
    {
        if (empty($title) && empty($cateIds) && empty($extra)) {
            throw new VSException(
                'Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết',
                'article_filter_empty'
            );
        }

        if (empty($cateIds)) {
            $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a WHERE ';
            $whereSql = 'a.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) . ' ';
        } else {
            $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
            'LEFT JOIN ' . $this->_categoryObjectTable . ' co ' .
            'ON co.' . $this->_categoryObjectPrefix . 'object_id = a.' . $this->_primaryKey . ' ' .
            'AND co.' . $this->_categoryObjectPrefix . 'object_type = ' . $this->doQuote('Article') . ' WHERE ';
            $whereSql = 'co.' . $this->_categoryObjectPrefix . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($cateIds)) . ') ';
        }

        $hasTitleSearch = false;
        if (!empty($title)) {
            if (VSSetting::s("{$moduleName}_search_clean_keyword", 1)) {
                $cleanKeyword = VSString::unicodeAlphaNumeric($title);
            } else {
                $cleanKeyword = $title;
            }

            $kwLimit = VSSetting::s("{$moduleName}_search_keywork_limit", 3);
            $noSpace = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < $kwLimit) {
                throw new VSException('Từ khoá tìm kiếm phải có ít nhất %d ký tự không bao gồm khoảng trắng và các ký tự đặc biệt', $moduleName . '_search_keyword_length_error', $kwLimit);
            }

            if (VSSetting::s("{$moduleName}_search_title_fulltext", 1)) {
                $whereSql .= 'AND MATCH(a.' . $this->_fieldPrefix . 'title) AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE) ';
            } else {
                $whereSql .= 'AND ' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote("%$cleanKeyword%") . ' ';
            }

            $hasTitleSearch = true;
        }

        if (!empty($extra['from'])) {
            // Converting datetime input value
            $from = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['from'] . ' 00:00:00');
            $whereSql .= 'AND ' . $this->_fieldPrefix . 'published_at>=' . $this->doQuote($from) . ' ';
            unset($extra['from']);
        }

        if (!empty($extra['to'])) {
            // Converting datetime input value
            $to = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $extra['to'] . ' 24:00:00');
            $whereSql .= 'AND ' . $this->_fieldPrefix . 'published_at<=' . $this->doQuote($to) . ' ';
            unset($extra['to']);
        }

        if (!empty($extra['author'])) {
            $whereSql .= 'AND ' . $this->_fieldPrefix . 'author_id=' . $extra['author'] . ' ';
            unset($extra['author']);
        }

        // Load categories
        $loadCategory = false;
        if (!empty($extra['load_category'])) {
            $loadCategory = $extra['load_category'];
            unset($extra['load_category']);
        }

        if (!empty($extra['pagesize'])) {
            $pageSize = intval($extra['pagesize']);
            unset($extra['pagesize']);
        } else {
            $pageSize = VSSetting::s('global_admin_default_pagesize', 15);
        }

        $paging = true;
        if (isset($extra['paging'])) {
            $paging = $extra['paging'];
            unset($extra['paging']);
        }

        $whereArr = [];
        if (!empty($extra)) {
            foreach ($extra as $field => $value) {
                if (empty($value) || !$this->_entity->hasField($field)) {
                    continue;
                }

                if (is_array($value)) {
                    $whereArr[] = '`' . $this->_fieldPrefix . $field . '` IN (' . VSString::implode(',', $value, '\'%s\'') . ')';
                    continue;
                }

                if (!is_numeric($value)) {
                    $value = $this->doQuote($value);
                }

                if (strstr(trim($field, ' '), ' ')) {
                    $f = explode(' ', $field);

                    if (count($f) == 2) {
                        $whereArr[] = '`' . $this->_fieldPrefix . $f[0] . '` ' . $f[1] . ' ' . $value;
                    } else {
                        $whereArr[] = $f[0] . '(`' . $this->_fieldPrefix . $f[1] . '`) ' . $f[2] . ' ' . $value;
                    }
                } else {
                    $whereArr[] = '`' . $this->_fieldPrefix . $field . '` = ' . $value;
                }
            }
        }

        if (!empty($whereArr)) {
            if (!empty($whereSql)) {
                $whereSql .= ' AND ';
            }

            $whereSql .= VSString::implode(' AND ', $whereArr);
        }

        $order = '';
        if (false === $hasTitleSearch) {
            // Default sorting
            $orderSetting = 'published_at';
            if (!empty(VSRequest::vs(0))) {
                $orderSetting = VSSetting::s(VSRequest::vs(0) . '_order_by', 'published_at');
            }

            $order = ' ORDER BY a.' . $this->_fieldPrefix . $orderSetting . ' DESC';
            if (isset($filters['sort'])) {
                $filters['sort'] = VSArray::removeNull($filters['sort']);

                if (!empty($filters['sort'])) {
                    $order = ' ' . $this->_buildSortQuery($filters['sort']);
                }
            }
        }

        $sql .= $whereSql . $order;

        $result = $this->getPagingByCustomSQL($sql, $pageSize, $paging);
        $items = $this->parseEntities($result);

        // Get categories
        if ($loadCategory) {
            $modelCategory = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $categories = [];
            $categories = $modelCategory->getByModule($moduleName);
            $modelCategoryObject->mapItems($items, $categories);
        }

        return $items;
    }

    public function getRecent($filters = [])
    {
        $filters['status'] = VSArticleStatus::NOT_DISABLE;
        $filters['sort'] = [
            'created_at' => 'DESC',
            'published_at' => 'DESC',
        ];

        $articles = $this->getAll($filters);

        return $articles;
    }

    public function getAll($filters = [])
    {
        $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        if (isset($filters['category'])) {
            return $this->getByCategory($filters['category'], $limit);
        }

        $isSearch = false;
        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ';
        // Get categories
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        /**
         * Determine condition
         */
        $condition = [];
        $condition[] = 'a.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        // Get modules category
        // Identify request module
        $requestModule = VSRequest::vs(0);
        if (!empty($filters['module'])) {
            $requestModule = $filters['module'];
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
            $condition[] = 'a.' . $this->_fieldPrefix . 'author_profile_id = ' . intval($filters['author']);
        }

        if (isset($filters['status'])) {
            if ($filters['status'] == VSArticleStatus::NOT_DISABLE) {
                $condition[] = 'a.' . $this->_fieldPrefix . 'status > ' . VSArticleStatus::DISABLE;
            } else {
                $condition[] = 'a.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
            }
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

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $sql .= 'WHERE ' . VSString::implode(' AND ', $condition) . ' ' . $order;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $articles = $this->parseEntities($data);

        $categories = [];
        if (!empty($requestModule) && VSSetting::s($requestModule . '_show_categories', 0)) {
            $categories = $modelCategory->getByModule($requestModule);
            $modelCategoryObject->mapItems($articles, $categories);
        }

        return $articles;
    }

    public function getByCategory($categoryId = 0, $paging = true, $limit = 0)
    {
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $requestModule = VSRequest::vs(0);
        $categories = [];
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $categories = $modelCategory->getByModule($requestModule);
        }

        $sql = 'SELECT a.*,co.' . $this->_categoryObjectPrefix . 'object_id FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_categoryObjectTable . ' co
            ON co.' . $this->_categoryObjectPrefix . 'object_id = a.' . $this->_primaryKey . '
            AND co.' . $this->_categoryObjectPrefix . 'object_type =' . $this->doQuote('Article') . ' WHERE ';

        if (empty($categoryId)) {
            $sql .= 'co.' . $this->_categoryObjectPrefix . 'object_id is null ' .
            'AND a.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) .
            ' AND a.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote($requestModule);
        } else {
            $sql .= 'co.' . $this->_categoryObjectPrefix . 'category_id=' . intval($categoryId);
        }

        $sql .= ' ORDER BY a.' . $this->_fieldPrefix . 'order DESC,a.' . $this->_fieldPrefix . 'published_at DESC';

        if (empty($limit)) {
            $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $articles = $this->parseEntities($data);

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
            $products = $modelProduct->getRelatedProducts('Article', $article->getId());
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
        if (VSSetting::s(VSRequest::vs(0) . '_show_faqs', 0)) {
            //$modelFAQs = VSModel::load('Faqs');
            //$modelQuestion = VSModel::load($modelFAQs,'Question');
            //$modelQuestion->loadByObject($article);
        }
        $this->loadLogs($article);

        return $article;
    }

    public function loadLogs(VSArticleEntity $article, $filters = [])
    {
        $tableLog = TABLE_PREFIX . 'logs';
        $prefixLog = 'logs_';
        $tableArchieve = TABLE_PREFIX . 'archieved_articles';
        $prefixArchieve = 'archieved_articles_';
        $sqlLog = 'SELECT l.*, ar.* FROM ' . $tableLog . ' l
            LEFT JOIN ' . $tableArchieve . ' ar
                ON ar.' . $prefixArchieve . 'log_id = l.' . $prefixLog . 'id
            WHERE l.' . $prefixLog . 'object_type = ' . $this->doQuote('Article') . '
                AND l.' . $prefixLog . 'object_id = ' . $article->getId() . '
            ORDER BY l.' . $prefixLog . 'created_at DESC';

        $limit = 10;
        if (!empty($fitlers['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = true;
        if (!empty($filters['paging'])) {
            $paging = false;
        }

        $data = $this->getPagingByCustomSQL($sqlLog, $limit, $paging);

        $modelLog = VSModel::load('Log');
        $modelArchieve = VSModel::load('Article', 'Archieve');

        $logs = [];
        foreach ($data as $row) {
            $log = $modelLog->parseEntity($row);
            if (!empty($row[$prefixArchieve . 'id'])) {
                $archieve = $modelArchieve->parseEntity($row);
                $log->setArchieve($archieve);
            }

            $logs[$log->getId()] = $log;
        }

        $article->setLogs($logs);

        return $logs;
    }

    public function countByStatus($status = null)
    {
        $condition = "";
        if (null !== $status) {
            $condition = $this->_fieldPrefix . 'status = ' . intval($status);
        }

        return $this->count($condition);

    }
    
}
