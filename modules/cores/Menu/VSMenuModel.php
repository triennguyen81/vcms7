<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'menus';
    protected $_primaryKey     = 'menus_id';
    protected $_fieldPrefix    = 'menus_';
    private $__data            = array();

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

    public function getAll($active = false)
    {
        $condition = array();
        if ($active) {
            $condition = array($this->_fieldPrefix . 'status' => 1);
        }

        $data = $this->get(array(), $condition, "ORDER BY " . $this->_primaryKey);
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }

    public function getMenu($id = 0)
    {
        $id = intval($id);

        if (isset($this->__data[$id])) {
            return $this->__data[$id];
        }

        $data = $this->get(array(), array($this->_primaryKey => $id));
        if (empty($data)) {
            throw new VSException("Không tìm thấy menu với id được cung cấp", 'menu_not_exist');
        }

        $item                         = clone $this->_entity->init(current($data));
        $this->__data[$item->getId()] = $item;

        return $item;
    }

    public function insertMenu($data = array())
    {
        $this->_entity->init($data);

        $id = clone $this->insert($this->_entity->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu menu", 'menu_insert_error');
        }

        $this->_entity->setId($id);

        return $id;
    }

    public function deleteMenu($id = 0)
    {
        // Error deleting?
        if (!$this->delete($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu menu", 'menu_delete_error');
        }

        unset($this->__data[$item->getId()]);

        return true;
    }

    public function updateMenu($id = 0, $data = array())
    {
        $item = $this->_entity->init($data);

        if ($data['menus_parent_id'] == $id) {
            throw new VSException("Id menu và id cha menu không thể trùng nhau", 'menu_parent_error');
        }

        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menu_update_error');
        }

        return true;
    }

}
