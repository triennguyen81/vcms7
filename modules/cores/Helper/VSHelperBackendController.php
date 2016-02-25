<?php
/**
 * Class VSHelperBackendController
 */

class VSHelperBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this);
    }

    public function disable() {
        $this->__setStatus();
    }

    public function enable() {
        $this->__setStatus(1);
    }

    private function __setStatus($status = 0) {
        $menuId = $this->request->get('menu_id');

        try {
            $this->model->setStatus($menuId, $status);
            echo 'true';
        }
        catch (VSException $e) {
            echo $e->message();
        }
    }

    public function delete() {
        $menuId = $this->request->vs(2);

        try {
            $menuTitle = $this->model->getItem($menuId)->getTitle();
            $this->model->deleteMenu($menuId);
            $msg = sprintf($this->lang->t('adminmenu_delete_success',"Menu %s (#%d) đã được xoá thành công"),
                    $menuTitle,$menuId);
            $this->setMessage($msg);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to('adminmenu');
    }

    public function postEdit() {
        if($this->request->post('cancel')) {
            VSRedirect::to('adminmenu');
            return;
        }

        $helpers = $this->model->getAll();
        $menuData = $this->validate->run($this->request->post(), array(
            'admin_menus_title' => 'required',
        ));
        if($menuData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('adminmenu/index',array(
                'menudata'  => $this->request->post(),
                'menus'     => $helpers,
                'edit'      => true
            ));
            return;
        }

        $menuId = $this->request->post('admin_menus_id');
        $menuTitle = $this->request->post('admin_menus_title');

        try {
            $this->model->updateMenu($menuId,$menuData);
            $msg = sprintf($this->lang->t('adminmenu_edit_success',"Menu %s (#%d) được cập nhật thành công"),
                    $menuTitle,$menuId);
            $this->setMessage($msg);
            VSRedirect::to('adminmenu');
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('adminmenu/index',array(
                'menudata'  => $menuData,
                'menus'     => $helpers,
                'edit'      => true
            ));
        }
    }

    public function edit() {
        $menuId = $this->request->vs(2);

        try {
            $menuItem = $this->model->getItem($menuId);
            $menuData = $menuItem->getMappingData();
            $menuData['admin_menus_title'] = $menuItem->getTitle();
            $menuData['admin_menus_id'] = $menuItem->getId();

            $helpers = $this->model->getAll();
            $this->view->render('adminmenu/index',array(
                'menus'     => $helpers,
                'menudata'  => $menuData,
                'edit'      => true
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('adminmenu');
        }
    }

    public function index()
    {
        $helpers = $this->model->getAll();

        $this->view->make(array('helpers' => $helpers));
    }

    public function postIndex() {
        $menuData = $this->validate->run($this->request->post(), array(
			'admin_menus_title' => 'required',
		));

        $helpers = $this->model->getAll();

        if ($menuData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->make(array(
                'menudata'  => $this->request->post(),
                'menus'     => $helpers
            ));
            return;
        }

        try {
            $this->model->insertMenu($menuData);
            $msg = $this->lang->t('adminmenu_add_success',"Thêm menu mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('adminmenu');
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'menudata'  => $menuData,
                'menus'     => $helpers
            ));
        }
    }
}
