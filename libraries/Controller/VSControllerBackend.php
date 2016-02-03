<?php
/**
 * Class VSControllerBackend
 */

class VSControllerBackend extends VSController
{
    private static $__instance = null;

    /**
     * GetInstance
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
        $this->lang    = VSLanguageBackend::getInstance();
        $this->setting = VSSettingBackend::getInstance();
        $this->view    = VSView::getInstance($this);
        $this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
        $this->view->addGlobal('LANG', $this->lang);
        $this->view->addGlobal('SETTING', $this->setting);
        $this->view->addGlobal('THIS', $this);
        $this->view->addGlobal('SESSION', VSSession::getInstance());
    }

    public function start()
    {
        //VSModel::getInstance()->load('VSSettingModel', null, 'init');
        // Load admin menu
        $moduleModel = VSModel::getInstance()->load('VSModuleModel');
        if ($moduleModel->isInstalled('Adminmenu')) {
            $adminMenus = VSModel::getInstance()->load('VSAdminmenuModel')->getAll(true, true);
            $this->view->addGlobal('MENU', $adminMenus);
        }

        $controllerName = $this->request->getControllerName();
        $actionName     = $this->request->getActionName();

        $controllerName = $controllerName ? $controllerName : 'VSAdminBackendController';
        $actionName     = $actionName ? $actionName : 'index';
        //echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();

        // Check if module is installed
        $moduleName = VSString::getModuleName($controllerName);
        if (!$moduleModel->isInstalled($moduleName)
            && $controllerName != 'VSAdminBackendController'
            && $controllerName != 'VSModuleBackendController') {
            $this->setErrors(sprintf($this->lang->t('global_module_not_installed', "Module %s mà bạn gọi chưa được cài đặt, vui lòng tìm trong danh sách và cài đặt module này"), $moduleName));
            VSRedirect::to('module/install');
        }

        if (empty(VSSession::adminIsLoggedIn()) && ($actionName != 'postLogin')) {
            $controllerName = 'VSAdminBackendController';
            $actionName     = 'login';
        }
        $this->load($controllerName, $actionName);
    }
}
