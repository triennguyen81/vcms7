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
        $this->model = VSModel::getInstance()->load($this, 'VSModuleModel');
    }

    public function index() {
        $modules = $this->model->getAll();
        //echo "<pre>";var_dump($modules);exit();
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
                            $moduleName,$actionText,$forText);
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
