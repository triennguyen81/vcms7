<?php
/**
 * Class VSAdminLoginController
 */

class VSBackendMenuController extends VSBackendController
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (!isset(self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
        {
            parent::__construct();
            $this->model = VSModel::getInstance()->load($this, 'VSMenuModel');
        }

        public function index()
        {
            $menuIds = $this->model->getMenuDescendants();
            $menus = $this->model->getTree();
            $levels = $this->model->getLevels();

            foreach($menus as $k => $v) {
                echo str_repeat("- ",$levels[$k]);
                echo "ID: ".$v->getId()." => ".$v->getData('menus_key')."<br />";
            }
            //$this->view->make($menus);
        }

        // Add menu
        public function add() {
            // Just test array, this one will be pulled from Create new menu form later
            $menuInputData = array(
                'menus_parent_id'   => 10,
                'menus_key'         => 'test_key',
                'menus_object_type' => 'test_object_type',
                'menus_item_id'     => 0,
                'menus_title'       => 'Test',
                'menus_url'         => 'test_url',
                'menus_target'      => 'blank',
                'menus_status'       => true,
                'menus_created_at'  => '',
                'menus_updated_at'  => ''
            );

            // This one for making sure data of menu item must be valid type
            $menuItem = $this->model->makeMenuItem($menuInputData);
            //echo "<pre>";var_dump($menuItem->getMappingData());exit();
            $this->model->addMenu($menuItem);
        }

        public function edit() {
            $menuInputData = array(
                'menus_id'          => 3,
                'menus_parent_id'   => 2,
                'menus_key'         => 'edit_test_key',
                'menus_object_type' => 'edit_test_object_type',
                'menus_item_id'     => 0,
                'menus_title'       => 'Edit Test',
                'menus_url'         => 'edit_test_url',
                'menus_target'      => 'edit_blank',
                'menus_status'      => true,
                'menus_created_at'  => '',
                'menus_updated_at'  => ''
            );

            // This one for making sure data of menu item must be valid type
            $menuItem = $this->model->makeMenuItem($menuInputData);
            // // echo "<pre>";var_dump($menuItem);exit();
            $this->model->editMenu($menuItem);
        }

        public function delete() {
            $this->model->deleteMenu(2);
        }
}
