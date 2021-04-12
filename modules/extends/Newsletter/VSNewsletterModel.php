<?php
/**
 * Class VSNewsletterModel
 */

class VSNewsletterModel extends VSModelBackend
{
    protected $_tableName    = TABLE_PREFIX . 'newsletters';
    protected $_primaryKey   = 'newsletters_id';
    protected $_fieldPrefix  = 'newsletters_';
    protected $_newsletterId = 'newsletter_id';

    protected $_langTable  = TABLE_PREFIX . 'newsletter_langs';
    protected $_langPrefix = 'newsletter_langs_';

    protected $_tableObjects  = TABLE_PREFIX . 'newsletters_objects';
    protected $_prefixObjects = 'newsletters_objects_';

    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    protected $_useCategory = true;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Overwrite function get an item with its primary key.
     * @param  integer $itemId
     * @param boolean $reload reload item (updated from db) or get it from cache
     * @return object return Entity object
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $itemId = intval($itemId);
        $item   = parent::getItem($itemId, $reload);

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();

            $where = array(
                $this->_langPrefix . $this->_newsletterId => $item->getId(),
                $this->_langPrefix . 'lang'               => $langCode,
            );

            $newsletter = $this->get([], $where, '', $this->_langTable);

            if (!empty($newsletter)) {
                $item->setTitleLang($newsletter[0][$this->_langPrefix . 'title'], $langCode);
            }
        }

        return $item;
    }

    /**
     * get all newsletters
     * @param  boolean $getDisabled just get any newsletters with status=1 if false, otherwise get all
     * @return array object newsletter entity
     */
    public function getAll($getDisabled = true)
    {
        $arrWhere = [
            $this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode(),
        ];

        if (!$getDisabled) {
            $arrWhere[$this->_fieldPrefix . 'status'] = 1;
        }

        $data = $this->getPagingData([
            'where' => $arrWhere,
            'order' => $this->_primaryKey . ' DESC',
        ]);
        return $this->parseEntities($data);
    }

    public function getRecent($langCode = null)
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . 'lang' => $langCode,
            $this->_fieldPrefix . 'status' => 1,
        ), 'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 0,1');

        if (empty($data)) {
            return [];
        }

        if (!empty($data[0][$this->_primaryKey])) {
            return $this->getItem($data[0][$this->_primaryKey]);
        }

        return [];
    }

    public function getRecentByStatus($status = 1, $langCode = null)
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . 'lang'   => $langCode,
            $this->_fieldPrefix . 'status' => intval($status),
        ), 'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 0,1');

        if (empty($data)) {
            return [];
        }

        if (!empty($data[0][$this->_primaryKey])) {
            return $this->getItem($data[0][$this->_primaryKey]);
        }

        return [];
    }

    /**
     * Get newsletters remain
     * @param  integer $limit Limit of newsletters
     * @return array          List newsletter entities remain
     */
    public function getRemains($limit = 0)
    {
        $limit = intval($limit);
        $list  = $this->get([], array(
            $this->_fieldPrefix . 'lang'   => VSLanguagePublic::getInstance()->getLanguage()->getCode(),
            $this->_fieldPrefix . 'status' => 1,
        ), 'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 1,' . $limit);

        return $this->parseEntities($list);
    }

    /**
     * Load newsletters for each of categories.
     * @param  array  $categories - List of VSCategoryEntity.
     * @param  array  $filters    - List of filters
     * @return array              - List of loaded VSNewsletterEntity.
     */
    public function loadByCategories($categories = [], $filters = [])
    {
        if (empty($categories)) {
            return [];
        }

        $conditions = [];

        if (isset($filters['status'])) {
            $conditions[] = 'n.' . $this->_fieldPrefix . 'status=' . intval($filters['status']);
        }

        $sql = [];
        foreach ($categories as $categoryId => $category) {
            $conditions['category'] = 'co.' . $this->_prefixCategory . 'category_id = ' . $categoryId;
            $stringCondition        = VSSTring::implode(' AND ', $conditions);

            $sql[] = 'SELECT n.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' n
                LEFT JOIN ' . $this->_tableCategory . ' co
                    ON co.' . $this->_prefixCategory . 'object_id = n.' . $this->_primaryKey . '
                WHERE ' . $stringCondition . '
                ORDER BY n.' . $this->_fieldPrefix . 'order DESC,n.' . $this->_primaryKey . ' DESC' . (empty($filters['limit']) ? '' : ' LIMIT 0,' . $limit);
        }

        $unionSql = 'SELECT l.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS l';

        $data = $this->query($unionSql);

        $list = [];
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            $categories[$row['category_id']]->addChild($item);
            $list[$item->getId()] = $item;
        }

        return $list;
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = [], $options = [])
    {
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $newsletterId = parent::add($data);
        $langData     = array(
            $this->_langPrefix . $this->_newsletterId => $newsletterId,
        );

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();

            if ($langCode == $data['lang']) {
                continue;
            }

            $langData[$this->_langPrefix . 'lang'] = $langCode;

            if (!empty($data['title_' . $langCode])) {
                $langData[$this->_langPrefix . 'title'] = $data['title_' . $langCode];
                $this->insert($langData, $this->_langTable);
            }
        }
    }

    /**
     * Overwite edit method of parent.
     * @param  integer $itemId - Item id to edit.
     * @param  array   $data   - Data to update.
     * @return boolean
     */
    public function edit($itemId = 0, $data = [], $options = [])
    {
        $newsletter = parent::edit($itemId, $data);

        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langData = [];
            $langCode = $lang->getCode();

            if ($langCode == VSLanguageBackend::getInstance()->getContentLanguage()->getCode()) {
                continue;
            }

            $where = array(
                $this->_langPrefix . $this->_newsletterId => $newsletter->getId(),
                $this->_langPrefix . 'lang'               => $langCode,
            );

            $newsletterLang = $this->get([], $where, '', $this->_langTable);

            if (isset($data['title_' . $langCode])) {
                $langData[$this->_langPrefix . 'title'] = $data['title_' . $langCode];

                if (empty($newsletterLang)) {
                    $this->insert($langData, $this->_langTable);
                } else {
                    $this->update($langData, $where, '', $this->_langTable);
                }
            }
        }
    }

    /**
     * Add list object ids to newsletter
     * @param integer $newsletterId Id of newsletter
     * @param mixed   $object       Object type
     * @param array   $objectIds    List object ids
     * @param integer $objectOrders List orders of objects
     */
    public function addObjects($newsletterId = 0, $object = null, $objectIds = [], $objectOrders = [])
    {
        if (empty($newsletterId)) {
            throw new VSException('Bản tin cần thêm đối tượng không tồn tại', 'newsletter_add_objects_error_exist');
        }

        if (empty($object) || empty($objectIds)) {
            throw new VSException('Không có đối tượng nào được chọn để liên kết với bản tin', 'newsletter_add_objects_error_empty');
        }

        $moduleName = VSModule::parseName($object);

        // Start building mass insert query
        $data = array(
            $this->_prefixObjects . $this->_newsletterId => $newsletterId,
            $this->_prefixObjects . 'object_type'        => $moduleName,
            $this->_prefixObjects . 'order'              => 0,
        );

        $arrValues = $arrBind = [];
        foreach ($objectIds as $key => $objId) {
            $data[$this->_prefixObjects . 'object_id'] = intval($objId);

            if (!empty($objectOrders[$key])) {
                $data[$this->_prefixObjects . 'order'] = intval($objectOrders[$key]);
            }

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableObjects . '` ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Query insert objects to newsletter error.');
        }

        return true;
    }

    /**
     * Load objects for list newsletters
     * @param  mixid  $object      Object type (string or object)
     * @param  array  $newsletters List objects newsletter entity
     */
    public function loadObjects($object = null, $newsletters = [])
    {
        if (empty($object) || empty($newsletters)) {
            return;
        }

        $moduleName = VSModule::parseName($object);

        try {
            $objectModel = VSModel::load($moduleName);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return;
        }

        $sql = 'SELECT * FROM ' . $this->_tableObjects . ' ' .
        'WHERE ' . $this->_prefixObjects . $this->_newsletterId . ' IN (' . VSString::implode(',', VSArray::keys($newsletters)) . ') ' .
        'AND ' . $this->_prefixObjects . 'object_type=? ' .
        'ORDER BY ' . $this->_prefixObjects . 'order DESC';

        $data = $this->query($sql, [$moduleName]);
        if (empty($data)) {
            return;
        }

        $objectIds = [];
        foreach ($data as $v) {
            $objectIds[] = $v[$this->_prefixObjects . 'object_id'];
        }

        $objects = $objectModel->getByIds($objectIds);

        foreach ($data as $v) {
            $objId        = $v[$this->_prefixObjects . 'object_id'];
            $newsletterId = $v[$this->_prefixObjects . $this->_newsletterId];

            if ($objects[$objId] instanceof VSEntity) {
                $newsletters[$newsletterId]->addObjects([$objId => $objects[$objId]]);
            }
        }
    }

    /**
     * Remove objects from newsletter
     * @param  integer $newsletterId Id of newsletter
     * @param  mixed   $object       Object type (string or object entity)
     * @param  array   $objectIds    Array of object id
     */
    public function removeObjects($newsletterId = 0, $object = null, $objectIds = [])
    {
        if (empty($newsletterId)) {
            throw new VSException('Bản tin cần xóa đối tượng không tồn tại', 'newsletter_remove_object_error_exist');
        }

        $moduleName = VSModule::parseName($object);
        $arrBind    = [$newsletterId];

        $sql = 'DELETE FROM ' . $this->_tableObjects . ' ' .
        'WHERE ' . $this->_prefixObjects . $this->_newsletterId . '=?';

        if (!empty($object)) {
            $sql .= ' AND ' . $this->_prefixObjects . 'object_type=?';
            $arrBind[] = $moduleName;
        }

        if (!empty($objectIds)) {
            $sql .= ' AND ' . $this->_prefixObjects . 'object_id IN (' . VSString::implode(',', VSArray::parseInt( $objectIds)) . ')';
        }

        $this->query($sql, $arrBind);
    }

    /**
     * Update object order in newletter
     * @param  integer $newsletterId Id of newsletter
     * @param  mixed   $object       Object type (string or object entity)
     * @param  integer $objectId     Id of object
     * @param  integer $order        Order
     */
    public function updateObjectOrder($newsletterId = 0, $object = null, $objectId = 0, $order = 0)
    {
        if (empty($newsletterId) || empty($object) || empty($objectId)) {
            throw new VSException('Không đủ điều kiện để cập nhật thứ tự cho đối tượng của bản tin.', 'newsletter_update_object_order_empty');
        }

        $newsletterId = intval($newsletterId);
        $moduleName   = VSModule::parseName($object);
        $objectId     = intval($objectId);
        $order        = intval($order);

        $this->update(
            [$this->_prefixObjects . 'order' => $order],
            array(
                $this->_prefixObjects . $this->_newsletterId => $newsletterId,
                $this->_prefixObjects . 'object_type'        => $moduleName,
                $this->_prefixObjects . 'object_id'          => $objectId,
            ),
            '', $this->_tableObjects
        );
    }

    public function getOrderObjects($newsletterId = 0, $object = null)
    {
        if (empty($newsletterId) || empty($object)) {
            return [];
        }

        $newsletterId = intval($newsletterId);
        $moduleName   = VSModule::parseName($object);
        $list         = [];
        $data         = $this->get([], array(
            $this->_prefixObjects . $this->_newsletterId => $newsletterId,
            $this->_prefixObjects . 'object_type'        => $moduleName,
        ), '', $this->_tableObjects);

        foreach ($data as $k => $v) {
            $list[$v[$this->_prefixObjects . 'object_id']] = $v[$this->_prefixObjects . 'order'];
        }

        return $list;
    }
}
