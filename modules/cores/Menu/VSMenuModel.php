<?php
/**
 * Class VSMenuModel
 */
require_once VS_CORE_PATH."Menu/VSMenuItem.php";

class VSMenuModel extends VSBinaryTree
{
    protected $_tableName = TABLE_PREFIX."menus";
    protected $_menuTree;

    public function __construct()
    {
        parent::__construct();
        self::_setPrimaryKey("menus_id");
        self::_setKeyField("menus_key");
        self::_setFieldPrefix("menus_");
    }

    public function getLevels() {
        return $this->_getLevels();
    }

    public function getMenuDescendants($menuId=NULL)
    {
        $menuIds = $this->_getDescendants($menuId);
        $this->_menuTree = $this->_tree;
        return $menuIds;
    }

    public function getTree() {
        $this->_menuTree = $this->_getTree("VSMenuItem");
        return $this->_menuTree;
    }

    public function deleteMenu($menuId=0) {
        echo $this->_getTreeHeight();
        //$this->_deleteNode($menuId);
    }

    /**
     * Add new menu item to database
     * @param $menuItem MenuItem object
     * @return $menuItemId int
     */

    public function addMenu($menuItem) {
        if(get_class($menuItem) != "VSMenuItem") {
            VSDebug::log("Invalid parameter for VSMenuModel::addMenu(). Parameter must be VSMenuItem object.");
            return;
        }

        $menuItemId = $this->_appendChild($menuItem->getParentId(),$menuItem->getMappingData());

        return $menuItemId;
    }

    /**
     * Add new menu item to database
     * @param $menuItem MenuItem object
     * @return $menuItemId int
     */

    public function editMenu($menuItem) {
        if(get_class($menuItem) != "VSMenuItem") {
            VSDebug::log("Invalid parameter for VSMenuModel::editMenu(). Parameter must be VSMenuItem object.");
            return;
        }

        if(!$menuItem->getId()) {
            VSDebug::log("Call VSMenuModel::editMenu but Menu object have no ID.");
            return;
        }
        echo $this->_getChildAtIndex(2,-1);
        echo $this->_getChildAtIndex(2,1);exit();
        // $this->_updateNode($menuItem->getId(),$menuItem->getMappingData());
        return true;
    }

    /**
     * Make tree item as BinaryTreeItem object
     * @param $data Data pull from database
     * @return BinaryTreeItem object
     */
    public function makeMenuItem($data=array()) {
        // Binary item part
        $menuItem = new VSMenuItem();
        $menuItem->setId($data['menus_id']);
        $menuItem->setParentId($data['menus_parent_id']);
        $menuItem->setLeft($data['menus_left']);
        $menuItem->setRight($data['menus_right']);
        $menuItem->setData($data);
        // Menu item part
        $menuItem->setKey($data['menus_key']);
        $menuItem->setObjectType($data['menus_object_type']);
        $menuItem->setItemId($data['menus_item_id']);
        $menuItem->setTitle($data['menus_title']);
        $menuItem->setUrl($data['menus_url']);
        $menuItem->setTarget($data['menus_target']);
        $menuItem->setStatus($data['menus_status']);
        $menuItem->setCreatedAt($data['menus_created_at']);
        $menuItem->setUpdatedAt($data['menus_updated_at']);

        return $menuItem;
    }
}
