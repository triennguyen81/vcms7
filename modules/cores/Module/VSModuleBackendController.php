<?php
/**
 * Class VSModuleBackendController
 */

class VSModuleBackendController extends VSControllerBackend
{
    private static $__instance = null;
    public $model;

    /**
     * GetInstance
     * @return $__instance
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

    public function uninstall() {
        $moduleId = $this->request->vs(2);

        $result = $this->model->uninstall($moduleId);

        if($result['type'] === FALSE) {
            $this->setErrors($result['msg']);
            VSRedirect::to('module');
        }

        $this->setMessage($result['msg']);
        VSRedirect::to('module');
    }

    public function upgrade() {
        $moduleId = $this->request->vs(2);

        $result = $this->model->upgrade($moduleId);

        if($result['type'] === FALSE) {
            $this->setErrors($result['msg']);
            VSRedirect::to('module');
        }

        $this->setMessage($result['msg']);
        VSRedirect::to('module');
    }

    public function doInstall() {
        $moduleClass = $this->request->vs(2);

        $result = $this->model->install($moduleClass);

        if($result['type'] === FALSE) {
            $this->setErrors($result['msg']);
            VSRedirect::to('module/install');
        }

        $this->setMessage($result['msg']);
        VSRedirect::to('module/install');
    }

    public function install() {
        $uninstalledModules = $this->model->getUninstalledModules();
        $this->view->make(array('umodules' => $uninstalledModules));
    }

    public function postEdit() {
        if($this->request->post('cancel')) {
            VSRedirect::to('module');
            return;
        }

        $moduleId = $this->request->post('modules_id');
        $modules = $this->model->getAll();
        $moduleItem = $this->model->getModule($moduleId);

        if(!$moduleItem) {
            $errorMsg = $this->lang->t('module_not_exist',"Module mà bạn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('module/index',array(
                            'modules'     => $modules
                        ));
            return;
        }

        $moduleData = $moduleItem->getMappingData();
        $moduleData['modules_id'] = $moduleItem->getId();
        $moduleData['modules_title'] = $moduleItem->getTitle();
        $moduleData['modules_description'] = $moduleItem->getDescription();

        $postData = $this->validate->run($this->request->post(), array(
			'modules_title' => 'required'
		));

        $moduleData = array_merge($moduleData,$this->request->post());

        if($postData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->render('module/index',array(
                'moduledata'  => $moduleData,
                'modules'     => $modules,
                'edit'      => true
            ));
            return;
        }

        if(!$this->model->updateModule($moduleItem->getId(),$postData)) {
            $errorMsg = $this->lang->t('module_update_error',"Có lỗi xảy ra trong quá trình cập nhật dữ liệu module");
            $this->setErrors($errorMsg);
            $this->view->render('module/index',array(
                'moduledata'  => $moduleData,
                'modules'     => $modules,
                'edit'      => true
            ));
            return;
        }

        $msg = sprintf($this->lang->t('module_edit_success',"Module %s (#%d) được cập nhật thành công"),
                $moduleItem->getTitle(),$moduleItem->getId());
        $this->setMessage($msg);
        VSRedirect::to('module');
    }

    public function edit() {
        $moduleId = $this->request->vs(2);
        $modules = $this->model->getAll();
        $moduleItem = $this->model->getModule($moduleId);

        if(!$moduleItem) {
            $errorMsg = $this->lang->t('module_not_exist',"Module mà bạn thao tác không tồn tại");
            $this->setErrors($errorMsg);
            $this->view->render('module/index',array('modules' => $modules));
            return;
        }

        $moduleData = $moduleItem->getMappingData();
        $moduleData['modules_id'] = $moduleItem->getId();
        $moduleData['modules_title'] = $moduleItem->getTitle();
        $moduleData['modules_description'] = $moduleItem->getDescription();
        $this->view->render('module/index',array(
            'modules'     => $modules,
            'moduledata'  => $moduleData,
            'edit'      => true
        ));
    }

    public function postIndex() {
        $moduleData = $this->validate->run($this->request->post(), array(
			'modules_title' => 'required',
            'modules_class' => 'required'
		));

        $modules = $this->model->getAll();

        if ($moduleData === false) {
            $this->setErrors($this->validate->getErrors($this));
			$this->view->make(array(
                'moduledata'  => $this->request->post(),
                'modules'     => $modules
            ));
            return;
        }

        if(!$this->model->createModule($moduleData)) {
            $errorMsg = $this->lang->t('module_create_error',"Có lỗi xảy ra trong quá trình tạo module");
            $this->setErrors($errorMsg);
            $this->view->make(array(
                'moduledata'  => $moduleData,
                'modules'     => $modules
            ));
            return;
        }

        $msg = $this->lang->t('module_add_success',"Thêm module mới thành công");
        $this->setMessage($msg);
        VSRedirect::to('module');
    }

    public function index() {
        $modules = $this->model->getAll();
        $this->view->make(array('modules' => $modules));
    }

    private function __changeStatus($key='status',$status=false) {
        $moduleId = $this->request->vs(2);
        $modules = $this->model->getAll();

        if(!$module = $this->model->getModule($moduleId)) {
            $errorMsg = $this->lang->t('module_not_existed',"Không tìm thấy module với module id: ").$moduleId;
            $this->setErrors($errorMsg);
            $this->view->render('module/index',array('modules' => $modules));
            return;
        }

        $moduleName = $module->getTitle();
        $action = $status?'enable':'disable';
        $actionText = $status?'bật':'tắt';
        $forText = ($key=='status')?'':' '.$key;
        $field = ($key=='status')?$key:'is_'.$key;
        if(!$this->model->updateStatus($field,$status,$moduleId)) {
            $errorMsg = sprintf($this->lang->t('module_'.$action.'_'.$key.'_error',"Có lỗi xảy ra trong quá trình %s%s cho module: %s"),
                                $actionText, $forText, $moduleName);
            $this->setErrors($errorMsg);
            $this->view->render('module/index',array('modules' => $modules));
            return;
        }

        $forText = ($key=='status')?'':' cho '.$key;
        $success = sprintf($this->lang->t('module_'.$action.'_'.$key.'_success',"Module [%s] được %s%s thành công."),
                            $moduleName, $actionText, $forText);
        $this->setMessage($success);
        VSRedirect::to('module');
    }

    public function disableAdmin() {
        $this->__changeStatus('admin');
    }

    public function enableAdmin() {
        $this->__changeStatus('admin',true);
    }

    public function enablePublic() {
        $this->__changeStatus('public',true);
    }

    public function disablePublic() {
        $this->__changeStatus('public');
    }

    public function enable() {
        $this->__changeStatus('status',true);
    }

    public function disable() {
        $this->__changeStatus();
    }
}
