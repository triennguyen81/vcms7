<?php
/**
 * Class VSModelBackend
 */

class VSModelBackend extends VSModel
{
    private static $__instance = null;
    private $__db;

    /**
     * Get field prefix property
     * @return string - Field prefix.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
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
        if (!$this->__db) {
            $config = VSConfig::getInstance();
            $host       = $config->getDatabase('host', 'backend');
            $database   = $config->getDatabase('database', 'backend');
            $username   = $config->getDatabase('username', 'backend');
            $password   = $config->getDatabase('password', 'backend');
            $this->__db = VSDatabase::getInstance($host, $database, $username, $password);
        }
        
        parent::__construct($this->__db);
    }

    /**
     * Add
     * @param array $data
     */
    public function add($data = array())
    {
        if ($this->_entity->hasField('virtual')) {
            $data[$this->_fieldPrefix . 'virtual'] = VSRequest::vs(0);
        }

        $this->_entity->init($data);
        $this->start();
        $itemId = $this->insert($this->_entity->getMappingData());

        if (!$itemId) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu cho đối tượng", 'global_insert_item_error');
        }

        $this->_entity->setId($itemId);

        // Processing categories
        if ($this->_entity->hasMultipleCategories()) {
            try {
                $categoryModel = VSModel::getInstance()->load('Category');
                $categoryIds   = $data[$this->_fieldPrefix . 'categories'];
                $this->_entity->addCategoryIds($categoryIds);
                $categoryModel->addCategories($this, $itemId, $categoryIds);
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }

        // Check if this entity has slug field, insert to path
        if ($this->_entity->hasField('slug')) {
            $pathModel = VSModel::getInstance()->load('Path');
            $pathModel->addPath($this->_entity);
        }

        return $itemId;
    }

    /**
     * Edit
     * @param  integer $itemId
     * @param  array   $data
     * @return boolean
     */
    public function edit($itemId = 0, $data = array())
    {
        if (count($data) < 0) {
            throw new VSException("Không nhận được dữ liệu để cập nhật", 'global_item_update_no_data');
        }

        // Getting item with old data
        $oldItem = $this->getItem($itemId);
        $item    = $this->getEntity($data);
// $this->back();ddd($item->getMappingData());
        $this->start();
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }

        // Processing categories
        if ($this->_entity->hasMultipleCategories()) {
            try {
                $categoryModel = VSModel::getInstance()->load('Category');
                $categoryIds   = $data[$this->_fieldPrefix . 'categories'];
                $this->_entity->addCategoryIds($categoryIds);
                $categoryModel->addCategories($this, $itemId, $categoryIds);
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }

        if ($this->_entity->hasField('slug')) {
            $pathModel = VSModel::getInstance()->load('Path');
            $pathModel->editPath($oldItem, $item);
        }

        return true;
    }

    /**
     * SetStatus
     * @param integer $itemId
     * @param integer $status
     */
    public function setStatus($itemId = 0, $status = 0)
    {
        $item = $this->getItem($itemId);
        $data = array($this->_fieldPrefix . 'status' => $status);
        $item->init($data);

        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }
        return true;
    }

    /**
     * UpdateField
     * @param  integer $itemId
     * @param  string  $field
     * @param  string  $value
     */
    public function updateField($itemId = 0, $field = '', $value = '')
    {
        $item = $this->getItem($itemId);
        $data = array($field => $value);
        $item->init($data);

        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }

        return $value;
    }

    /**
     * Remove
     * @param  integer $itemId
     * @return boolean
     */
    public function remove($itemId = 0)
    {
        // Just make sure item exist
        $item = $this->getItem($itemId);

        // Begin transaction
        $this->start();
        if ($this->delete($itemId) === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình xoá đối tượng", 'global_item_delete_error');
        }

        $this->_removePath();

        $this->end();
        return true;
    }

    protected function _removePath()
    {
        $item = $this->_entity;
        if (!$item->hasField('slug')) {
            return;
        }

        $itemPath = $item->getRealPath();

        try {
            $pathModel = VSModel::getInstance()->load('Path');
            $result    = $pathModel->removeByReal($itemPath);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    /**
     * Adding column to table
     * @param $properties (array) - Column properties: name, type, unsigned, zerofill, notnull, after, index, unique
     * @return boolean - false if error
     */
    protected function addColumn($properties)
    {
        $properties['name']  = $this->_fieldPrefix . $properties['name'];
        $properties['after'] = $this->_fieldPrefix . $properties['after'];
        return $this->__db->addColumn($this->_tableName, $properties);
    }

    /**
     * Search description.
     * @param  $keyword (string) - Must have at least 3 characters exclude space and special characters.
     * @param $columns (array) - Optional, if this parameter isn't passed, this method will search some default text field.
     * @param $extra (array) - Optional, extra sql conditions.
     * @author Nam Nguyen <nam.nv@vietsol.net>, edited with paging by BabyWolf (Tony Nguyen)
     */
    public function search($keyword, $columns = array(), $extra = array())
    {
        $cleanKeyword = VSString::filterSearchKeyword($keyword);
        if (strlen($cleanKeyword) < 3) {
            throw new VSException(
                'Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                'search_keyword_length_error'
            );
        }

        // If columns have been passed, build it
        if (!empty($columns)) {
            $columnString = VSDatabase::getColumnString($this->_fieldPrefix, $columns);
        } else {
            if ($this->_entity->hasField('title')) {
                $columns[] = 'title';
            }

            if ($this->_entity->hasField('name')) {
                $columns[] = 'name';
            }

            $columnString = VSDatabase::getColumnString($this->_fieldPrefix, $columns);
        }

        if (empty($columns)) {
            throw new VSException(__METHOD__ . " - No specified field to search");
        }

        // Prepare query for counting & search
        $searchSql = 'SELECT * FROM `' . $this->_tableName . '` WHERE ';
        $whereSql  = 'MATCH(' . $columnString . ') AGAINST(\'' . $cleanKeyword . '\' IN NATURAL LANGUAGE MODE)';

        if (isset($extra['order'])) {
            $order = $extra['order'];
            unset($extra['order']);
        }

        if (!empty($extra)) {
            foreach ($extra as $field => $value) {
                if (!is_numeric($value)) {
                    $vale = $this->doQuote($value);
                }

                if (strstr(trim($field, " "), " ")) {
                    $f = explode(" ", $field);
                    $whereSql .= " AND `" . $f[0] . "` " . $f[1] . " " . $value;
                } else {
                    $whereSql .= " AND `" . $field . "` = " . $value;
                }

            }
        }

        $searchSql .= $whereSql;
        if (isset($order)) {
            $searchSql .= " " . $order;
        }

        // Identify start row
        if ($pageSize = VSSetting::s(VSRequest::vs(0) . '_default_pagesize', 15)) {
            $currentPage = intval(VSRequest::get('page'));
            if ($currentPage < 1) {
                $currentPage = 1;
            }

            $startRow = ($currentPage - 1) * $pageSize;
            // Counting results
            $totalRow = $this->count($whereSql);
            // Reset naughty start row
            if ($startRow > $totalRow) {
                $startRow = $totalRow - $pageSize;
            }

            if ($startRow < 0) {
                $startRow = 0;
            }
            // Setting start row and limit record set
            $searchSql .= " LIMIT " . $startRow . "," . $pageSize;
            // Build paging
            $paging                = VSPaging::getInstance();
            $this->_pagingElements = $paging->build($totalRow, $pageSize);
        }

        $results = $this->query($searchSql);
        $data    = array();
        foreach ($results as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $item;
        }

        $this->_items = array_merge($data, $this->_items);

        return $data;
    }

    /**
     * Insert method
     * @param  array $data
     * @param  string $tableName
     * @return integer
     */
    protected function insert($data = array(), $tableName = '')
    {
        if (empty($tableName)) {
            return $this->__db->insert($this->_tableName, $data);
        }

        return $this->__db->insert($tableName, $data);
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @param  string $tableName
     * @return integer
     */
    protected function update($data = array(), $where = array(), $sql = '', $tableName = '')
    {
        if (empty($tableName)) {
            return $this->__db->update($this->_tableName, $data, $where, $sql);
        }

        return $this->__db->update($tableName, $data, $where, $sql);
    }

    /**
     * Update order
     * @param  interger $id
     * @param  interger  $value
     * @return integer
     */
    public function updateOrder($id, $value)
    {
        return $this->__db->update($this->_tableName,
            array(
                $this->_fieldPrefix . 'order' => $value,
            ),
            array(
                $this->_primaryKey => $id,
            )
        );
    }

    /**
     * Create method
     * @param  array  $data
     * @return integer
     */
    protected function create()
    {
        return $this->__db->create($this->_tableName, $this->_variables, $this->_primaryKey);
    }

    /**
     * Save method
     * @param  array   $data
     * @param  integer $id
     * @param  array   $where
     * @return integer
     */
    protected function save($id = 0)
    {
        return $this->__db->save($this->_tableName, $this->_variables, $this->_primaryKey, $id);
    }

    /**
     * Delete method
     * @param  integer $id
     * @return integer
     */
    public function delete($id = 0)
    {
        return $this->__db->delete($this->_tableName, $this->_primaryKey, $id);
    }

    /**
     * Mass delete by condition method
     * @param  string $where
     * @param  string $tableName
     * @return integer
     */
    protected function massDelete($where = array(), $tableName = '')
    {
        if (empty($tableName)) {
            return $this->__db->massDelete($this->_tableName, $where);
        }

        return $this->__db->massDelete($tableName, $where);
    }

}
