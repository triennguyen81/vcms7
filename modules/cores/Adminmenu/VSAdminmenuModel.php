<?php
/**
 * Class VSMenuModel
 */
require_once VS_CORE_PATH."Adminmenu/VSAdminMenuItem.php";

class VSAdminmenuModel extends VSModelBackend
{
    protected $_tableName = TABLE_PREFIX."admin_menus";
    protected $_primaryKey = "admin_menus_id";
    protected $_menu = array();

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll() {
        // First get all top level menu
        $menuData1 = $this->get(array(),array('admin_menus_parent_id' => 0),"ORDER BY admin_menus_order");
        foreach($menuData1 as $k => $v) {
            $menuItem = $this->_makeMenuItem($v);
            $this->_menu[$menuItem->getId()] = $menuItem;
        }

        // Getting all second level menu
        $menuData2 = $this->get(array(),array('admin_menus_parent_id <>' => 0), "ORDER BY admin_menus_order");
        foreach($menuData2 as $k => $v) {
            $menuItem = $this->_makeMenuItem($v);
            $this->_menu[$menuItem->getParentId()]->addChild($menuItem);
        }

        return $this->_menu;
    }

    protected function _makeMenuItem() {
        $menuItem = new VSAdminMenuItem();
        $menuItem->setId($data['admin_menus_id']);
        $menuItem->setParentId($data['admin_menus_parent_id']);
        $menuItem->setPath($data['admin_menus_path']);
        $menuItem->setIcon($data['admin_menus_icon']);
        $menuItem->setOrder($data['admin_menus_order']);
        $menuItem->setStatus($data['admin_menus_status']);
        $menuItem->setCreatedAt($data['admin_menus_created_at']);
        $menuItem->setUpdatedAt($data['admin_menus_updated_at']);

        return $menuItem;
    }
}
