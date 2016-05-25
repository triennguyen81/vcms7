<?php
/**
 * Class VSAdminmenuBackendController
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
        $this->model = VSModel::getInstance()->load($this);

        $this->view->addNav($this->lang->t(VSRequest::vs(0)."_nav","Quản lý menu admin"),'adminmenu');
    }

    public function postEditTitle() {
        $name  = $this->request->post('name');
        $id = $this->request->post('pk');
        $value = $this->request->post('value');

        try {
            $item = $this->model->getItem($id);
            $item->setTitle($value);
            VSJson::response(array('value'=> $value));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function changeMethod() {
        $method = $this->request->get('method');
        $url = $this->request->get('url');
        VSSession::set('adminmenu_method',$method);
        VSRedirect::to($url);
    }

    public function postMove() {
        $id = $this->request->post('item_id');
        $order = $this->request->post('order');
        $parentId = $this->request->post('parent_id');

        try {
            $this->model->move($id,$parentId,$order);
            echo "true";
        }
        catch(VSException $e) {
            echo $e->message();
        }
    }

    public function postEdit() {
        if($this->request->post('cancel')) {
            VSRedirect::to('adminmenu');
            return;
        }

        $menus = $this->model->getAll();
        $menuData = $this->validate->run($this->request->post(), array(
            'admin_menus_title' => 'required',
        ));
        if($menuData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('adminmenu/index',array(
                'menudata'  => $this->request->post(),
                'items'     => $menus,
                'edit'      => true
            ));
            return;
        }

        $menuId = $this->request->post('admin_menus_id');
        $menuTitle = $this->request->post('admin_menus_title');

        try {
            $this->model->edit($menuId,$menuData);
            $msg = sprintf($this->lang->t('adminmenu_edit_success',"Menu %s (#%d) được cập nhật thành công"),
                    $menuTitle,$menuId);
            $this->setMessage($msg);
            VSRedirect::to('adminmenu');
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('adminmenu/index',array(
                'menudata'  => $menuData,
                'items'     => $menus,
                'edit'      => true
            ));
        }
    }

    public function edit() {
        $this->view->addNav($this->lang->t(VSRequest::vs(0).'_nav_edit',"Chỉnh sửa menu"));

        $menuId = $this->request->vs(2);

        try {
            $menuItem = $this->model->getItem($menuId);
            $menus = $this->model->getAll();
            $menuData = $menuItem->getMappingData();
            $menuData['admin_menus_title'] = $menuItem->getTitle();
            $menuData['admin_menus_id'] = $menuItem->getId();


            $this->view->render('adminmenu/index',array(
                'items'     => $menus,
                'menudata'  => $menuData,
                'edit'      => true
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('adminmenu');
        }
    }

    public function postIndex() {
        $menuData = $this->validate->run($this->request->post(), array(
			'admin_menus_title' => 'required',
		));

        $menus = $this->model->getAll();

        if ($menuData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->render('Adminmenu/index',array(
                'menudata'  => $this->request->post(),
                'items'     => $menus
            ));
            return;
        }

        try {
            $this->model->add($menuData);
            $msg = $this->lang->t('adminmenu_add_success',"Thêm menu mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('adminmenu');
        }
        catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Adminmenu/index',array(
                'menudata'  => $menuData,
                'items'     => $menus
            ));
        }
    }
}
