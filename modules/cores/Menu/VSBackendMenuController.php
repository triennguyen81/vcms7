<?php
/**
 * Class VSAdminLoginController
 */

class VSBackendMenuController extends VSBackendController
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
            $menuList = $this->model->getAllMenus();
            //print "<pre>";var_dump($menuList);exit();
            $this->view->make($menuList);
        }

        public function createForm() {
        }
}
