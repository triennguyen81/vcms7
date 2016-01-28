<?php
/**
 * Class VSLanguageBackendController
 */

class VSLanguageBackendController extends VSControllerBackend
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

    public function delete() {
        $menuId = $this->request->vs(2);
        $menuItem = $this->model->getMenu($menuId);
        $menus = $this->model->getAll();

        $errorMsg = "";
        if(!$menuItem) {
            $errorMsg = $this->lang->t('adminmenu_not_exist',"Menu mà bạn muốn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('adminmenu/index',array('menus' => $menus));
            return;
        }

        $menuTitle = $menuItem->getTitle();
        if(!$this->model->deleteMenu($menuId)) {
            $errorMsg = sprintf($this->lang->t('adminmenu_delete_error',"Có lỗi xảy ra trong quá trình xoá menu %s (#%d)"),
                        $menuTitle,$menuItem->getId());
            $this->setErrors($errorMsg);
            $this->view->render('adminmenu/index',array('menus' => $menus));
            return;
        }

        $msg = sprintf($this->lang->t('adminmenu_delete_success',"Menu %s (#%d) đã được xoá thành công"),
                $menuTitle,$menuItem->getId());
        $this->setMessage($msg);
        VSRedirect::to('adminmenu');
    }

    public function postEdit() {
        if($this->request->post('cancel')) {
            VSRedirect::to('adminmenu');
            return;
        }

        $menuId = $this->request->post('admin_menus_id');
        $menus = $this->model->getAll();
        $menuItem = $this->model->getMenu($menuId);

        if(!$menuItem) {
            $errorMsg = $this->lang->t('adminmenu_not_exist',"Menu mà bạn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('adminmenu/index',array(
                            'menus'     => $menus
                        ));
            return;
        }

        $menuData = $this->validate->run($this->request->post(), array(
			'admin_menus_title' => 'required',
		));
        if($menuData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->render('adminmenu/index',array(
                'menudata'  => $this->request->post(),
                'menus'     => $menus,
                'edit'      => true
            ));
            return;
        }

        if($menuData['admin_menus_parent_id'] == $menuItem->getId()) {
            $errorMsg = $this->lang->t('adminmenu_parent_error',"Menu id và parent id không thể trùng nhau");
            $this->setErrors($errorMsg);
            $this->view->render('adminmenu/index',array(
                'menudata'  => $menuData,
                'menus'     => $menus,
                'edit'      => true
            ));
            return;
        }

        if(!$this->model->updateMenu($menuItem->getId(),$menuData)) {
            $errorMsg = $this->lang->t('adminmenu_update_error',"Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu");
            $this->setErrors($errorMsg);
            $this->view->render('adminmenu/index',array(
                'menudata'  => $menuData,
                'menus'     => $menus,
                'edit'      => true
            ));
            return;
        }

        $msg = sprintf($this->lang->t('adminmenu_edit_success',"Menu %s (#%d) được cập nhật thành công"),
                $menuItem->getTitle(),$menuItem->getId());
        $this->setMessage($msg);
        VSRedirect::to('adminmenu');
    }

    public function edit() {
        $menuId = $this->request->vs(2);
        $menus = $this->model->getAll();
        $menuItem = $this->model->getMenu($menuId);

        if(!$menuItem) {
            $errorMsg = $this->lang->t('adminmenu_not_exist',"Menu mà bạn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('adminmenu/index',array('menus' => $menus));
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
        $languages = $this->model->getAll();

        $this->view->make(array('languages' => $languages));
    }

    public function postIndex() {
        $languageData = $this->validate->run($this->request->post(), array(
			'languages_name' => 'required',
            'languages_code' => 'required',
            'languages_native' => 'required'
		));

        $languages = $this->model->getAll();

        if ($languageData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->make(array(
                'languagedata'  => $this->model->getEntity($this->request->post()),
                'languages'     => $languages
            ));
            return;
        }

        if(!$languageId = $this->model->add($languageData)) {
            $errorMsg = $this->lang->t('adminmenu_insert_error',"Có lỗi xảy ra trong quá trình thêm dữ liệu ngôn ngữ");
            $this->setErrors($errorMsg);
            $this->view->make(array(
                'languagedata'  => $this->model->getEntity($languageData),
                'languages'     => $menus
            ));
            return;
        }

        $msg = sprintf($this->lang->t('language_add_success',"Thêm ngôn ngữ mới thành công"),$this->model->getLanguage($languageId)->getName());
        $this->setMessage($msg);
        VSRedirect::to('language');
    }
}
