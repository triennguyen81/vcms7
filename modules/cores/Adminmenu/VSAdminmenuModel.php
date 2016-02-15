<?php
/**
 * Class VSAdminMenuModel
 */

class VSAdminmenuModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "admin_menus";
    protected $_primaryKey  = "admin_menus_id";
    protected $_fieldPrefix = "admin_menus_";
    protected $_menu        = array();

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

    public function setStatus($menuId = 0, $status = 0)
    {
        $menuItem   = $this->getMenu($menuId);
        $result = $this->update(array($this->_fieldPrefix . 'status' => $status),
            array($this->_primaryKey => $menuItem->getId()));

        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình thay đổi tình trạng menu",
                'adminmenu_update_status_error'
            );
        }

        return true;
    }

    public function updateMenu($menuId = 0, $data = array())
    {
        $menuItem = $this->_entity->init($data);

        if ($data['admin_menus_parent_id'] == $menuId) {
            throw new VSException(
                "Menu id và parent id không thể trùng nhau",
                'adminmenu_parent_error'
            );
        }

        $result = $this->update($menuItem->getMappingData(), array($this->_primaryKey => $menuItem->getId()));
        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu",
                'adminmenu_update_error'
            );
        }

        $menuItem->setTitle($data['admin_menus_title']);

        return true;
    }

    public function deleteMenu($menuId = 0)
    {
        $menuItem = $this->getMenu($menuId);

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

        unset($this->_menu[$menuItem->getId()]);

        return true;
    }

    public function getMenuByPath($path = "")
    {
        $menuData = $this->get(array(), array('admin_menus_path' => $path));

        if (empty($menuData)) {
            throw new VSException(
                "Không tìm thấy menu với đường dẫn được xác định",
                'adminmenu_path_not_exist'
            );
        }

        $menuItem                        = clone $this->_entity->init(current($menuData));
        $this->_menu[$menuItem->getId()] = $menuItem;

        return $menuItem;
    }

    public function getMenu($menuId = 0)
    {
        $menuId = intval($menuId);

        if (isset($this->_menu[$menuId])) {
            return $this->_menu[$menuId];
        }

        $menuData = $this->get(array(), array($this->_primaryKey => $menuId));

        if (empty($menuData)) {
            throw new VSException(
                "Không tìm thấy menu với id được xác định",
                'adminmenu_not_exist'
            );
        }

        $menuItem                        = clone $this->_entity->init(current($menuData));
        $this->_menu[$menuItem->getId()] = $menuItem;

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
            $menuItem->setTitle($data['admin_menus_title']);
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
            $condition = array('admin_menus_status' => 1);
        }

        $requestPath = null;
        if ($setActive) {
            $requestPath = VSRequest::getInstance()->vs();
        }

        $menuData = $this->get(array(), $condition, "ORDER BY admin_menus_parent_id, admin_menus_order");
        foreach ($menuData as $k => $v) {
            $menuItem = clone $this->_entity->init($v);
            if ($requestPath !== null && $requestPath == $menuItem->getPath()) {
                $menuItem->setActive();
            }

            if ($menuItem->getParentId()) {
                if (!isset($this->_menu[$menuItem->getParentId()])) {
                    continue;
                }

                if ($menuItem->isActive()) {
                    $this->_menu[$menuItem->getParentId()]->setActive();
                }

                $this->_menu[$menuItem->getParentId()]->addChild($menuItem);
            } else {
                $this->_menu[$menuItem->getId()] = $menuItem;
            }

        }
        return $this->_menu;
    }
}
