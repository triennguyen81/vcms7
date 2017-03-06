<?php
/**
 * Class VSModelPublic
 */

class VSModelPublic extends VSModel
{
    private static $__instance = null;
    private $__db;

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
            $host       = VSConfig::getDatabase('host', 'public');
            $database   = VSConfig::getDatabase('database', 'public');
            $username   = VSConfig::getDatabase('username', 'public');
            $password   = VSConfig::getDatabase('password', 'public');
            $this->__db = VSDatabase::getInstance($this, $host, $database, $username, $password);
        }
        parent::__construct($this->__db);
    }

    public function add($data = array()){
        $this->_entity->init($data, $this->_fieldPrefix);
        $this->start();
        $itemId = $this->insert($this->_entity->getMappingData());

        if (!$itemId) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình thêm dữ liệu cho đối tượng: %s",
                'global_insert_item_error', get_class($this)
            );
        }
        $this->_entity->setId($itemId);
        if ($this->_noCommit === false) {
            $this->end();
        }
        return $itemId;
    }

    protected function insert($data = array(), $tableName = '')
    {
        if(empty($data)) {
            throw new VSException(__METHOD__." - Data is empty to insert");
        }

        if (empty($tableName)) {
            $tableName = $this->_tableName;
        }

        return $this->__db->insert($tableName, $data);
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
        $data[$this->_primaryKey] = $itemId; // Make sure id is exactly when get entity below
        // Create entity with new data
        unset($this->_items[$itemId]);
        $item    = $this->parseEntity($data, $this->_fieldPrefix);

        $this->start();
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => intval($itemId)));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật đối tượng", 'global_update_item_error');
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }

        return $item;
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
     * Remove
     * @param  integer $itemId
     * @return boolean
     */
    public function remove($itemId = 0)
    {
        // Just make sure item exist, calling self because no need to use this child getItem function.
        $item = self::getItem($itemId);

        // Begin transaction
        $this->start();
        if ($this->delete($itemId) === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình xoá đối tượng", 'global_item_delete_error');
        }

        if($this->_noCommit === false)
            $this->end();

        return true;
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

}
