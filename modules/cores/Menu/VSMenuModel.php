<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSBinaryTree
{
    protected $tableName   = TABLE_PREFIX . 'menus';
    protected $primaryKey  = 'menus_id';
    protected $currentLang = 'vi'; // just for testing can delete later
    protected $menuTree;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all children menus of language menu as root
     */
<<<<<<< HEAD
    public function getAllMenus() {
        // Getting root menu
        $rootMenu = $this->getRootMenu();

        // If root menu is not existed
        if(!empty($rootMenu)) {
            //
        }
        return $menuList;
    }

    /**
     * Get root menu by current language
     */
    public function getRootMenu() {
        $rootMenu = $this->get($this->table,"menu_key=`@".$this->currentLang."`");

        if(!empty($rootMenu)) {
            // Get super root menu
            $superRootMenu = $this->getSuperRootMenu();
            $rootMenu = $this->createRootMenu($supperRootMenu);
        }

    }

    /**
     * Get root menu by current language
     */
    private function getSuperRootMenu() {
        $superRootMenuData = $this->get($this->table,"menu_parent_id=0");

        // If root menu is not existed, just creating it
        if(!empty($superRootMenuData)) {
            $superRootMenuId = $this->createSuperRootMenu();
            $superRootMenuData = $this->get($this->table,"menu_id=".$superRootMenuId;
        }

        $rootItem = array(  'id'            => $superRootMenuData['menu_id'],
                            'parentId'      => $superRootMenuData['menu_parent_id'],
                            'left'          => $superRootMenuData['menu_left'],
                            'right'         => $superRootMenuData['menu_right'],
                            'displayLevel'  => $superRootMenuData['menu_display_level']
                            );

        return VSBinaryTree::setRootItem($rootItem);
=======
    public function getAllMenus()
    {
        return;
>>>>>>> 9c34c198bf52d3bd96dc08ccbf9884b0470a67a3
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
        $superRootMenu = VSBinaryTree::createRoot();

        // Insert Language Menu to Database/
        $superRootMenuData = array(
                            'menus_parent_id'        => $superRootMenu->getParentId(),
                            'menus_left'             => $superRootMenu->getLeft(),
                            'menus_right'            => $superRootMenu->getRight(),
                            'menus_display_level'    => $superRootMenu->getDisplayLevel(),
                            'menus_key'              => 'root',
                            'menus_object_type'      => 'binarytree',
                            'menus_item_id'          => 0,
                            'menus_title'            => '',
                            'menus_url'              => '',
                            'menus_target'           => '',
                            'menus_status'           => 1,
                            'menus_created_at'       => time(),
                            'menus_updated_at'       => time()
                        );

        return $this->createMenu($superRootMenu->getParentId(), $superRootMenuData);
    }
}
