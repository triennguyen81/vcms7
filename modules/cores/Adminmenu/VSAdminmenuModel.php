<?php
/**
 * Class VSAdminMenuModel
 */

class VSAdminmenuModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "admin_menus";
    protected $_primaryKey  = "admin_menus_id";
    protected $_fieldPrefix = "admin_menus_";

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

    public function getLastId() {
        return $this->getLastRowId();
    }

    private function __countChildren($menuId=0) {
        $menuId = intval($menuId);
        return $this->count($this->_fieldPrefix.'parent_id='.$menuId);
    }

    public function updateMenu($menuId = 0, $data = array())
    {
        $menuId = intval($menuId);
        $menuItem = $this->_entity->init($data);

        if ($data[$this->_fieldPrefix.'parent_id'] == $menuId) {
            throw new VSException(
                "Menu id và parent id không thể trùng nhau",
                'adminmenu_parent_error'
            );
        }

        // Check if this menu has children
        if($this->__countChildren($menuId) > 0) {
            throw new VSException(
                "Hệ thống menu hai cấp, chỉ menu không có con mới có thể làm con của menu khác",
                'adminmenu_child_error'
            );
        }

        $result = $this->update($menuItem->getMappingData(), array($this->_primaryKey => $menuItem->getId()));
        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu",
                'adminmenu_update_error'
            );
        }

        $menuItem->setTitle($data[$this->_fieldPrefix.'title']);

        return true;
    }

    private function __deleteChildren($parentId=0) {
        $parentId = intval($parentId);
        // First getting all children
        $childrenData = $this->get(array(),array($this->_fieldPrefix."parent_id" => $parentId));
        foreach($childrenData as $data) {
            $menu = $this->_entity->init($data);
            $menu->removeTitle();
        }

        $this->massDelete(array($this->_fieldPrefix."parent_id" => $parentId));
    }

    public function remove($menuId = 0)
    {
        $menuItem = $this->getItem($menuId);

        // Saving title so that we can set it back if deleting error later
        $menuTitle = $menuItem->getTitle();
        $menuItem->removeTitle();

        // Error deleting?
        if (!$this->delete($menuId)) {
            // Set back the menu title
            $menuItem->setTitle($menuTitle);
            throw new VSException(
                "Có lỗi xảy ra trong quá trình xoá dữ liệu menu",
                'adminmenu_delete_error'
            );
        }

        if($menuItem->getParentId() > 0) {
            $this->__deleteChildren($menuItem->getParentId());
        }
        unset($this->_items[$menuItem->getId()]);

        return true;
    }

    public function getMenuByPath($path = "")
    {
        $menuData = $this->get(array(), array($this->_fieldPrefix.'path' => $path));

        if (empty($menuData)) {
            return false;
        }

        $menuItem                        = clone $this->_entity->init(current($menuData));
        $this->_items[$menuItem->getId()] = $menuItem;

        return $menuItem;
    }

    public function insertMenu($data = array())
    {
        $menuItem = clone $this->_entity->init($data);

        // Start transaction
        $this->start();
        $menuId = $this->insert($menuItem->getMappingData());

        if (!$menuId) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình insert menu",
                'adminmenu_insert_error'
            );
        }

        $menuItem->setId($menuId);
        try {
            $menuItem->setTitle($data[$this->_fieldPrefix.'title']);
        } catch (VSException $e) {
            $this->back(); // Transaction rollback
            throw $e;
        }

        $this->end(); // Commit transaction
        return $menuId;
    }

    public function getAll($getActive = false, $setActive = false)
    {

        $condition = array();
        if ($getActive) {
            $condition = array($this->_fieldPrefix.'status' => 1);
        }

        $requestPath = null;
        if ($setActive) {
            $requestPath = VSRequest::getInstance()->vs();
        }

        $menuData = $this->get(array(), $condition,
            "ORDER BY ".$this->_fieldPrefix."parent_id,".$this->_fieldPrefix."order");

        $menus = array();
        foreach ($menuData as $k => $v) {
            $menuItem = clone $this->_entity->init($v);
            if ($requestPath !== null && $requestPath == $menuItem->getPath()) {
                $menuItem->setActive();
            }

            if ($menuItem->getParentId() > 0) {
                if (!isset($menus[$menuItem->getParentId()])) {
                    continue;
                }

                if ($menuItem->isActive()) {
                    $menus[$menuItem->getParentId()]->setActive();
                }

                $menus[$menuItem->getParentId()]->addChild($menuItem);
            } else {
                $menus[$menuItem->getId()] = $menuItem;
            }

        }

        $this->_items = $menus;

        return $menus;
    }
}
