<?php
/**
 * Class VSVideoModel
 * @category Module
 * @package Video
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSVideoModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'videos';
    protected $_primaryKey = 'videos_id';
    protected $_fieldPrefix = 'videos_';

    protected $_categoryObjectTable = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    protected $_tableObject = TABLE_PREFIX . 'videos_objects';
    protected $_objectPrefix = 'videos_objects_';

    protected $_useCategory = true;

    public function getByTitle($title = '') {
        $data = $this->first([], [
            $this->_fieldPrefix.'title' => $title
        ]);
        
        if(empty($data)) return null;
        
        return $this->parseEntity($data);
    }

    public function getBySlug($slug = '') {
        $data = $this->first([], [
            $this->_fieldPrefix.'slug' => $slug
        ]);
        
        if(empty($data)) return null;
        
        return $this->parseEntity($data);
    }

    /**
     * Replace all content.
     * @param  string $from
     * @param  string $to
     * @return integer - Number of videos affected.
     */
    public function replace($from = '', $to = '')
    {
        if (empty($from)) {
            throw new VSException('Bạn chưa nhập vào nội dung cần thay thế', 'video_replace_empty_from');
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
     * @return array - List of VSVideoEntity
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
            throw new VSException('Không thể di chuyển module rỗng', 'video_migrate_all_empty');
        }

        $result = $this->update(
            [$this->_fieldPrefix . 'virtual' => $toClass],
            [$this->_fieldPrefix . 'virtual' => $fromClass]
        );

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình chuyển bài viết', 'video_migrate_error');
        }

        return $result;
    }

    public function migrate($moduleClass = '', $videoIds = [])
    {
        if (empty($moduleClass) || empty($videoIds)) {
            throw new VSException('Module rỗng hoặc không có danh sách bài viết để di chuyển', 'video_migrate_empty');
        }

        $count = 0;
        foreach ($videoIds as $id) {
            $result = $this->update(
                [$this->_fieldPrefix . 'virtual' => $moduleClass],
                [$this->_primaryKey => $id]
            );

            if ($result === false) {
                throw new VSException('Có lỗi xảy ra trong quá trình chuyển bài viết', 'video_migrate_error');
            }

            $count++;
        }

        return $count;
    }

    /**
     * Get related videos of an object.
     * @param  mixed  $object   - String of object name or instance of object.
     * @param  integer $objectId
     * @return array - List of VSVideoEntity
     */
    public function getRelatedVideos($object = null, $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSExeption(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);

        $sql = 'SELECT v.* FROM ' . $this->_tableName . ' a ' .
        'LEFT JOIN ' . $this->_tableObject . ' o ' .
        'ON v.' . $this->_primaryKey . '=o.' . $this->_objectPrefix . 'video_id ' .
        'WHERE o.' . $this->_objectPrefix . 'object_type=? ' .
        'AND o.' . $this->_objectPrefix . 'object_id=? ' .
        'ORDER BY v.' . $this->_fieldPrefix . 'published_at DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql, [$moduleName, $objectId]);

        $videos = $this->parseEntities($data);

        return $videos;
    }

    /**
     * Delete related products with specified list of id of an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId   - Id of object that has related products.
     * @param  array   $productIds - List of related product's id to delete.
     * @return boolean             - Result of deleting.
     */
    public function deleteRelated($object = null, $objectId = 0, $videoIds = [])
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);

        $sql = 'DELETE FROM ' . $this->_tableObject . '
            WHERE ' . $this->_objectPrefix . 'object_type = ?
            AND ' . $this->_objectPrefix . 'object_id = ?';

        if (!empty($videoIds)) {
            $sql .= ' AND ' . $this->_objectPrefix . 'video_id IN (' . VSString::implode(',', VSArray::parseInt($videoIds)) . ')';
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

        $video = parent::edit($itemId, $data, $options);

        return $video;
    }

    /**
     * This is a hook function called in parent model for edit process.
     * @see VSModelBackend::edit()
     */
    protected function _editHookProcess($itemId, $data = [])
    {
        if (isset($data['video_tags'])) {
            $this->__addTags($itemId, $data['video_tags']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0) && VSModule::checkInstall('Product')
            && !empty($data['product_ids'])) {
            $modelProduct = VSModel::load('Product');
            $modelProduct->addToObject('Video', $itemId, $data['product_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_video', 0)
            && !empty($data['video_ids'])) {
            $this->addToObject('Video', $itemId, $data['video_ids']);
        }
    }

    /**
     * Add tags to video.
     * @param  integer $itemId - Video id to add.
     * @param  string  $tags   - Tag string separated by commv.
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
        $data['language'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $itemId = parent::add($data,$options);

        if (!empty($data['video_tags'])) {
            $this->__addTags($itemId, $data['video_tags']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0) && VSModule::checkInstall('Product')
            && !empty($data['product_ids'])) {
            $modelProduct = VSModel::load('Product');
            $modelProduct->addToObject('Video', $itemId, $data['product_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_video', 0)
            && !empty($data['video_ids'])) {
            $this->addToObject('Video', $itemId, $data['video_ids']);
        }

        return $itemId;
    }

    /**
     * Add list of products to an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId     - Object id.
     * @param  array   $videoIds - List id of products.
     */
    public function addToObject($object = null, $objectId = 0, $videoIds = [])
    {
        // No need to do anything if there is no id.
        if (empty($videoIds)) {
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
        foreach ($videoIds as $videoId) {
            $data[$this->_objectPrefix . 'video_id'] = intval($videoId);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add video to object error. SQL: ' . $insertSql);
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

        if(VSModule::checkInstall('Profile')) $this->modelProfile = VSModel::load('Profile');
    }

    public function search($title = '', $cateIds = [], $extra = [])
    {
        if (empty($title) && empty($cateIds) && empty($extra)) {
            throw new VSException(
                'Bạn không có lựa chọn nào, hệ thống hiển thị tất cả bài viết',
                'video_filter_empty'
            );
        }

        if (empty($cateIds)) {
            $sql = 'SELECT v.* FROM ' . $this->_tableName . ' a WHERE ';
            $whereSql = 'v.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) . ' ';
        } else {
            $sql = 'SELECT v.* FROM ' . $this->_tableName . ' a ' .
            'LEFT JOIN ' . $this->_categoryObjectTable . ' co ' .
            'ON co.' . $this->_categoryObjectPrefix . 'object_id = v.' . $this->_primaryKey . ' ' .
            'AND co.' . $this->_categoryObjectPrefix . 'object_type = ' . $this->doQuote('Video') . ' WHERE ';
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
                $whereSql .= 'AND MATCH(v.' . $this->_fieldPrefix . 'title) AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE) ';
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

            $order = ' ORDER BY v.' . $this->_fieldPrefix . $orderSetting . ' DESC';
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
        $filters['status'] = VSVideoStatus::NOT_DISABLE;
        $filters['sort'] = [
            'created_at' => 'DESC',
            'published_at' => 'DESC',
        ];

        $videos = $this->getAll($filters);

        return $videos;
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
        $sql = 'SELECT v.* FROM ' . $this->_tableName . ' v ';
        // Get categories
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        /**
         * Determine condition
         */
        $condition = [];
        $condition[] = 'v.' . $this->_fieldPrefix . 'language = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        // Get modules category
        // Identify request module
        $requestModule = VSRequest::vs(0);
        if (!empty($filters['module'])) {
            $requestModule = $filters['module'];
        }

        // Virtual filter
        // Custom filter
        if ($this->virtualFilter && !empty($requestModule) && $this->_entity->hasField('virtual')) {
            $condition[] = 'v.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote($requestModule);
        }

        if (!empty($filters['ignore_ids'])) {
            $condition[] = 'v.' . $this->_primaryKey . ' NOT IN (' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }

        if (!empty($filters['author'])) {
            $condition[] = 'v.' . $this->_fieldPrefix . 'author_profile_id = ' . intval($filters['author']);
        }

        if (isset($filters['status'])) {
            if ($filters['status'] == VSVideoStatus::NOT_DISABLE) {
                $condition[] = 'v.' . $this->_fieldPrefix . 'status > ' . VSVideoStatus::DISABLE;
            } else {
                $condition[] = 'v.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
            }
        }

        /**
         * For sorting
         */
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $orderSetting = VSSetting::s('video_order_by', 'created_at');

            $order = 'ORDER BY v.' . $this->_fieldPrefix . $orderSetting . ' DESC';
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
        
        $videos = $this->parseEntities($data);

        $categories = [];
        if (!empty($requestModule) && VSSetting::s($requestModule . '_show_categories', 0)) {
            $categories = $modelCategory->getByModule($requestModule);
            $modelCategoryObject->mapItems($videos, $categories);
        }

        return $videos;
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

        $sql = 'SELECT v.*,co.' . $this->_categoryObjectPrefix . 'object_id FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_categoryObjectTable . ' co
            ON co.' . $this->_categoryObjectPrefix . 'object_id = v.' . $this->_primaryKey . '
            AND co.' . $this->_categoryObjectPrefix . 'object_type =' . $this->doQuote('Video') . ' WHERE ';

        if (empty($categoryId)) {
            $sql .= 'co.' . $this->_categoryObjectPrefix . 'object_id is null ' .
            'AND v.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) .
            ' AND v.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote($requestModule);
        } else {
            $sql .= 'co.' . $this->_categoryObjectPrefix . 'category_id=' . intval($categoryId);
        }

        $sql .= ' ORDER BY v.' . $this->_fieldPrefix . 'order DESC, v.' . $this->_primaryKey . ' DESC';

        if (empty($limit)) {
            $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $videos = $this->parseEntities($data);

        $modelCategoryObject->mapItems($videos, $categories);

        return $videos;
    }

    /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $video = parent::getItem($itemId, $reload);

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_product', 0)
            && VSModule::checkInstall('Product')) {
            $modelProduct = VSModel::load('Product');
            $products = $modelProduct->getRelatedProducts('Video', $video->getId());
            $video->addProducts($products);
            // Get product images
            VSFileHandler::requestFeatured('Video', VSArray::keys($video->products()));
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_video', 0)) {
            $videos = $this->getRelatedVideos('Video', $video->getId());
            $video->addVideos($videos);
            // Get video images
            VSFileHandler::requestFeatured('Video', VSArray::keys($video->videos()));
        }

        return $video;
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
