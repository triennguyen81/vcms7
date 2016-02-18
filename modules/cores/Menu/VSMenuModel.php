<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSBinaryTree
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'menus';
    protected $_primaryKey     = 'menus_id';
    protected $_fieldPrefix    = 'menus_';
    private $__data            = array();
    protected $_menuTree;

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
        self::_setPrimaryKey("menus_id");
        self::_setKeyField("menus_key");
        self::_setFieldPrefix("menus_");

        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getTree()
    {
        $this->_menuTree = $this->_getTree();
        return $this->_menuTree;
    }

    public function getLevels()
    {
        return $this->_getLevels();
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
            throw new VSException("Không tìm thấy menu với id được cung cấp", 'menus_not_exist');
        }

        $item                         = clone $this->_entity->init(current($data));
        $this->__data[$item->getId()] = $item;

        return $item;
    }

    public function insertMenu($data = array())
    {
        $item = clone $this->_entity->init($data);

        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu menu", 'menus_insert_error');
        }

        $this->_entity->setId($id);

        return $id;
    }

    public function updateMenu($id = 0, $data = array())
    {
        $item = $this->_entity->init($data);

        if ($data[$this->_fieldPrefix . 'parent_id'] == $id) {
            throw new VSException("Id menu và id cha menu không thể trùng nhau", 'menus_parent_error');
        }

        try
        {
            $result = $this->_updateNode($item->getId(), $item->getMappingData());
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menus_update_error');
            }
            $result = $this->_moveNodeAtIndex($item->getId(), $data[$this->_fieldPrefix . "parent_id"]);
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menus_update_error');
            }
        } catch (VSException $e) {
            throw $e;
        }

        return true;
    }

    public function deleteMenu($id = 0)
    {
        // Error deleting?
        if (!$this->_deleteNode($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu menu", 'menus_delete_error');
        }

        unset($this->__data[$id]);

        return true;
    }

    public function setStatus($id = 0, $status = 0)
    {
        $item   = $this->getMenu($id);
        $result = $this->update(array($this->_fieldPrefix . 'status' => $status), array($this->_primaryKey => $item->getId()));

        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thay đổi tình trạng menu", 'menus_update_status_error');
        }

        return true;
    }

}
