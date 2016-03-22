<?php
/**
 * Class VSVirtualBackendController
 */

class VSVirtualBackendController extends VSControllerBackend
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
        $this->moduleModel = VSModel::getInstance()->load('Module');
        $this->view->addNav($this->lang->t('virtual_nav',"Module ảo"),'virtual');

        $requestModule = $this->request->vs(0);

        if($requestModule != 'virtual') {
            $this->__loadModule();
        }
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('helper');
            return;
        }

        $helpers = $this->model->getAll();
        $this->validate->filterRules(array(
            'helpers_content' => 'basic_tags',
        ));

        $helperData = $this->validate->run($this->request->post(), array(
            'helpers_title' => 'required',
            'helpers_path'  => 'required',
        ), false);

        if ($helperData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('virtual/index', array(
                'helperdata' => $this->model->getEntity($this->request->post()),
                'helpers'    => $helpers,
                'edit'       => true,
                'paging'     => $paging,
            ));
            return;
        }

        $helperId = $this->request->post('helpers_id');

        try {
            $helper = $this->model->getItem($helperId);
            $this->model->edit($helperId, $helperData);
            $msg = sprintf($this->lang->t('virtual_edit_success', "Nội dung hướng dẫn %s (#%d) được cập nhật thành công"),
                $helper->getTitle(), $helperId);
            $this->setMessage($msg);
            VSRedirect::to('helper');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('virtual/index', array(
                'helperdata' => $helperData,
                'helpers'    => $helpers,
                'edit'       => true,
                'paging'     => $paging,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('virtual_nav_edit',"Chỉnh sửa"));
        $id = $this->request->vs(2);

        try {
            $item  = $this->model->getItem($id);
            $list = $this->model->getAll();
            $paging  = $this->model->getPagingElements();
            $this->view->render('virtual/index', array(
                'list'    => $list,
                'data' => $item,
                'edit'       => true,
                'paging'     => $paging,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('helper');
        }
    }

    public function postIndex() {
        $data = $this->validate->run($this->request->post(), array(
            'virtuals_name'             => 'required',
            'virtuals_class'             => 'required',
            'virtuals_parent_class'     => 'required',
        ));

        $aliasModules = VSArray::getAliasModules();
        $list = $this->model->getAll();
        $paging = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'       => $this->model->getEntity($this->request->post()),
                'modules' => $aliasModules,
                'list' => $list,
                'paging' => $paging
            ));
            return;
        }

        try {
            $this->model->add($data);
            $msg = $this->lang->t('virtual_add_success', "Thêm module ảo thành công!");
            $this->setMessage($msg);
            VSRedirect::to('virtual');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data'  => $this->model->getEntity($data),
                'modules' => $aliasModules,
                'list' => $list,
                'paging' => $paging
            ));
        }
    }

    public function index() {
        $this->view->addNav($this->lang->t('virtual_nav_index',"Danh sách"),'virtual/index');

        $aliasModules = VSArray::getAliasModules();
        $list = $this->model->getAll();
        $paging = $this->model->getPagingElements();
        $this->view->make(array(
            'modules' => $aliasModules,
            'list' => $list,
            'paging' => $paging
        ));
    }

    private function __getVirtualClass($moduleName="") {
        return VS.ucfirst($moduleName)."BackendController";
    }

    private function __loadModule() {
        // Getting real module
        $requestModule = $this->request->vs(0);
        $realModule = $this->model->getModule($requestModule);

        // Including it
        $modulePath = VSString::getModulePath($realModule->getClass());
        $virtualClass = $this->__getVirtualClass($realModule->getClass());
        require_once $modulePath.$virtualClass.PHP_EXT;

        $virtual = new $virtualClass;
        $actionName     = VSRequest::getInstance()->getActionName();
        $actionName     = $actionName ? $actionName : 'index';
        $virtual->$actionName();
    }
}
