<?php
/**
 * Class VSMenuBackendController
 */

class VSAdminmenuBackendController extends VSControllerBackend
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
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
        $this->model = VSModel::getInstance()->load($this, 'VSAdminmenuModel');
    }

    public function delete() {
        $menuId = $this->request->vs(2);
        $menuItem = $this->model->getMenu($menuId);
        $menus = $this->model->getAll();

        $errorMsg = "";
        if(!$menuItem) {
            $errorMsg = $this->lang->get('adminmenu_not_exist',"Menu mà bạn muốn thao tác không tồn tại");
            $this->view->render('adminmenu/index',array('errors' => array($errorMsg),'menus' => $menus));
            return;
        }

        $menuTitle = $menuItem->getTitle();
        if(!$this->model->deleteMenu($menuId)) {
            $errorMsg = sprintf($this->lang->get('adminmenu_delete_error',"Có lỗi xảy ra trong quá trình xoá menu %s (#%d)"),
                        $menuTitle,$menuItem->getId());
            $this->view->render('adminmenu/index',array('errors' => array($errorMsg),'menus' => $menus));
            return;
        }

        $menus = $this->model->getAll();
        $msg = sprintf($this->lang->get('adminmenu_delete_success',"Menu %s (#%d) đã được xoá thành công"),
                $menuTitle,$menuItem->getId());
        $this->view->render('adminmenu/index',array('success' => $msg, 'menus'=>$menus));
    }

    public function postEdit() {
        $menuId = $this->request->post('admin_menus_id');
        $menus = $this->model->getAll();
        $menuItem = $this->model->getMenu($menuId);

        if(!$menuItem) {
            $errorMsg = $this->lang->get('adminmenu_not_exist',"Menu mà bạn thao tác không tồn tại");
            $this->view->render('adminmenu/index',array(
                            'errors'    => array($errorMsg),
                            'menus'     => $menus
                        ));
            return;
        }

        $menuData = $this->validate->run($this->request->post(), array(
			'admin_menus_title' => 'required',
		));
        // $menuData['admin_menus_title'] = $menuItem->getTitle();
        // $menuData['admin_menus_id'] = $menuItem->getId();
        if($menuData === false) {
			$this->view->render('adminmenu/index',array(
                'errors'    => $this->validate->getErrors('adminmenu_','admin_menus_'),
                'menudata'  => $menuData,
                'menus'     => $menus,
                'edit'      => true
            ));
            return;
        }

        if($menuData['admin_menus_parent_id'] == $menuItem->getId()) {
            $errorMsg = $this->lang->get('adminmenu_parent_error',"Menu id và parent id không thể trùng nhau");
            $this->view->render('adminmenu/index',array(
                'errors'    => array($errorMsg),
                'menudata'  => $menuData,
                'menus'     => $menus,
                'edit'      => true
            ));
            return;
        }

        if(!$this->model->updateMenu($menuItem->getId(),$menuData)) {
            $errorMsg = $this->lang->get('adminmenu_update_error',"Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu");
            $this->view->render('adminmenu/index',array(
                'errors'    => array($errorMsg),
                'menudata'  => $menuData,
                'menus'     => $menus,
                'edit'      => true
            ));
            return;
        }

        $msg = sprintf($this->lang->get('adminmenu_edit_success',"Menu %s (#%d) được cập nhật thành công"),
                $menuItem->getTitle(),$menuItem->getId());
        $this->model->reset();
        $menus = $this->model->getAll();
        $this->view->render('adminmenu/index',array('success' => $msg,'menus' => $menus));
    }

    public function edit() {
        $menuId = $this->request->vs(2);
        $menus = $this->model->getAll();
        $menuItem = $this->model->getMenu($menuId);

        if(!$menuItem) {
            $errorMsg = $this->lang->get('adminmenu_not_exist',"Menu mà bạn thao tác không tồn tại");
            $this->view->render('adminmenu/index',array(
                            'errors'    => array($errors),
                            'menus'     => $menus
                        ));
            return;
        }

        $menuData = $menuItem->getMappingData();
        $menuData['admin_menus_title'] = $menuItem->getTitle();
        $menuData['admin_menus_id'] = $menuItem->getId();
        $this->view->render('adminmenu/index',array(
            'menus'     => $menus,
            'menudata'  => $menuData,
            'edit'      => true
        ));
    }

    public function index()
    {
        $menus = $this->model->getAll();

        $this->view->make(array('menus' => $menus));
    }

    public function postIndex() {
        $menuData = $this->validate->run($this->request->post(), array(
			'admin_menus_title' => 'required',
		));

        $menus = $this->model->getAll();

        if ($menuData === false) {
			$this->view->make(array(
                'errors'    => $this->validate->getErrors('adminmenu_','admin_menus_'),
                'menudata'  => $menuData,
                'menus'     => $menus
            ));
            return;
        }

        if(!$this->model->insertMenu($menuData)) {
            $error = $this->lang->get('adminmenu_insert_error',"Có lỗi xảy ra trong quá trình thêm dữ liệu menu");
            $this->view->make(array(
                'errors'    => array($error),
                'menudata'  => $menuData,
                'menus'     => $menus
            ));
            return;
        }

        $msg = $this->lang->get('adminmenu_add_success',"Thêm menu mới thành công");
        $menus = $this->model->getAll();
        $this->view->make(array('success' => $msg,'menus' => $menus));
    }
}
