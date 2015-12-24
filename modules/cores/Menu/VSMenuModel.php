<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSBinaryTree
{
    protected $tableName = TABLE_PREFIX."menus";
    protected $currentLang = 'vi'; // just for testing can delete later
    protected $menuTree;

    public function __construct()
    {
        self::_setPrimaryKey("menus_id");
        self::_setKeyField("menus_key");
        self::_setFieldPrefix("menus_");
    }

    /**
     * Get root menu by current language
     */
    public function getRootMenu() {
        return $this->getRoot();
    }

    /**
     * Get root menu by current language
     */
    private function getSuperRootMenu() {

}

    public function getAllMenus()
    {
        return $this->_getAll();
    }

    public function createMenu($parentId = 0, $menuData = array())
    {
        return $this->insert($this->table, $menuData);
    }

    /**
     * Create root menu, this one should be used once in VCMS.
     * So this one must be private and use inside this model.
     * @param $parentMenu BinaryTree object
     */
    private function createRootMenu($parentMenu) {
        $rootMenu = VSBinaryTree::createRoot();

        // Insert Language Menu to Database/
        $rootMenuData = array(
                            'menus_parent_id'        => $parentId,
                            'menus_left'             => $rootMenu->getLeft(),
                            'menus_right'            => $rootMenu->getRight(),
                            'menus_display_level'    => $rootMenu->getDisplayLevel(),
                            'menus_key'              => $this->currentLang,
                            'menus_object_type'      => 'rootmenu',
                            'menus_item_id'          => 0,
                            'menus_title'            => $this->currentLang,
                            'menus_url'              => $this->currentLang,
                            'menus_target'           => '',
                            'menus_status'           => 1,
                            'menus_created_at'       => time(),
                            'menus_updated_at'       => time()
                        );

        return $this->createMenu($superRootMenu->getParentId(), $rootMenuData);
    }

    /**
     * Create root menu, this one should be used once in VCMS.
     * So this one must be private and use inside this model.
     */
    private function createSuperRootMenu() {

    }
}
