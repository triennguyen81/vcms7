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

    public function index()
    {
        $modules = $this->model->getAll();
        //echo "<pre>";var_dump($modules);exit();
        $this->view->make(array('modules' => $modules));
    }

    public function disableAdmin()
    {
        $moduleId = $this->request->vs(2);
        $errors   = array();

        if (!$module = $this->model->getModule($moduleId)) {
            $errors[] = $this->lang->t('module_not_existed', "No module with specified id: ") . $moduleId;
            $this->view->render('module/index', array('errors' => $errors));
            return;
        }

        $moduleName = $module->getTitle();
        if (!$this->model->disableAdmin($moduleId)) {
            $errors[] = $this->lang->t('module_disable_admin_error', "An error occur while disabling admin function of module: ") . $moduleName;
            $this->view->render('module/index', array('errors' => $errors));
            return;
        }

        $success = sprintf($this->lang->t('module_disable_admin_success', "The module [%s] has been disabled"), $moduleName);
        $modules = $this->model->getAll();
        $this->view->render('module/index', array('success' => $success, 'modules' => $modules));
    }

    public function enableAdmin()
    {
        $moduleId = $this->request->vs(2);
        $errors   = array();

        if (!$module = $this->model->getModule($moduleId)) {
            $errors[] = $this->lang->t('module_not_existed', "No module with specified id: ") . $moduleId;
            $this->view->render('module/index', array('errors' => $errors));
            return;
        }

        $moduleName = $module->getTitle();
        if (!$this->model->enableAdmin($moduleId)) {
            $errors[] = $this->lang->t('module_enable_admin_error', "An error occur while disabling admin function of module: ") . $moduleName;
            $this->view->render('module/index', array('errors' => $errors));
            return;
        }

        $success = sprintf($this->lang->t('module_disable_admin_success', "The module [%s] has been disabled"), $moduleName);
        $modules = $this->model->getAll();
        $this->view->render('module/index', array('success' => $success, 'modules' => $modules));
    }

    public function enablePublic()
    {
        $this->model->enablePublic();
    }

    public function disablePublic()
    {
        $this->model->disablePublic();
    }

    public function enable()
    {
        $this->model->enable();
    }

    public function disable()
    {
        $this->model->disable();
    }
}
