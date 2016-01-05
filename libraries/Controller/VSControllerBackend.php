<?php

/**
 * Class VSControllerBackend
 * The heart of the application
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
        if (!isset(self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->view = VSView::getInstance($this);
        $this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
    }

    public function start()
    {
        $this->load('VSBackendSettingController');
        $this->load('VSBackendLangItemController');
        $this->load('VSBackendPathController');
        $this->load('VSBackendModuleController');

        $controllerName = $this->request->getControllerName();
        $actionName     = $this->request->getActionName();
        if ((empty($controllerName) && empty($actionName))) {
            if (VSSession::adminIsLoggedIn()) {
                VSRedirect::to('admin');
            }
            $controllerName = 'VSBackendAdminController';
            $actionName     = 'login';
        }
        if (!empty($controllerName) && !empty($actionName)) {
            $this->load($controllerName, $actionName);
        }

    }
}
