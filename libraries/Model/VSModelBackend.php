<<<<<<< HEAD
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
            $config     = VSConfig::getInstance();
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
=======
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
            $config     = VSConfig::getInstance();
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
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
