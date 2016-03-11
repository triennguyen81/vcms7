<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSMenu
{
    private static $__instance = null;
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
        self::_setPrimaryKey($this->_primaryKey);
        self::_setKeyField($this->_fieldPrefix . "key");
        self::_setFieldPrefix($this->_fieldPrefix);

        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getRootId() {
        return $this->_getRoot();
    }

    /**
     * Getting top level menus under language root
     * @return array - top level menus
     */
    public function getMenus() {
        $rootId = $this->_getRoot();
        $childrenIds = $this->_getFirstNChildren($rootId);

        $menus = array();
        foreach($childrenIds as $id) {
            $menus[] = $this->_items[$id];
        }

        return $menus;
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
        $item = clone $this->_entity->init($data);
        $node = $this->_getNode($id);

        try
        {
            //s($item->getParentId() . $node->getParentId());exit;
            if ($item->getParentId() != $node->getParentId()) {
                $result = $this->_moveNodeAtIndex($id, $item->getParentId());
                if ($result === false) {
                    throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menus_update_error');
                }
            }
            $result = $this->_updateNode($id, $item->getMappingData());
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menus_update_error');
            }
        } catch (VSException $e) {
            throw $e;
        }

        return true;
    }

    public function remove($id = 0)
    {
        try {
            $this->_deleteNode($id);
        }
        catch(VSException $e) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu menu", 'menus_delete_error');
        }

        unset($this->_items[$id]);

        return true;
    }
}
