<?php
/**
 * Class VSAdminLoginController
 */
require_once VS_LIBS_PATH."BinaryTree/VSBinaryTree.php";
class VSMenuController extends VSBackendController
{
        public $model;

        public function __construct()
        {
            parent::__construct();
            $this->model = new VSMenuModel();
            $this->index();
        }

        public function index()
        {
            // create Language Menu as Root
            $langRootMenu = VSBinaryTree::createRoot();
            // insert Language Menu to Database
            $langRootMenuParentId = $langRootMenu->getParentId();
            $langRootMenuData = array(
                                'menus_parent_id'        => $langRootMenu->getParentId(),
                                'menus_left'             => $langRootMenu->getLeft(),
                                'menus_right'            => $langRootMenu->getRight(),
                                'menus_display_level'    => $langRootMenu->getDisplayLevel(),
                                'menus_key'              => 'root',
                                'menus_object_type'      => 'binarytree',
                                'menus_item_id'          => 0,
                                'menus_title'            => 'vi',
                                'menus_url'              => 'vi',
                                'menus_target'           => '',
                                'menus_status'           => 1,
                                'menus_created_at'       => time(),
                                'menus_updated_at'       => time()
                            );

            $this->model->createMenu($langRootMenuParentId, $langRootMenuData);

            //d($this->model->createMenu());ß
            $this->view->make(array());
        }
}
