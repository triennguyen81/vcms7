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
        if (!isset(self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->lang = VSLanguageBackend::getInstance();
        $this->view = VSView::getInstance($this);
        $this->view->addGlobal('BASE_ADMIN', BASE_ADMIN);
    }

    public function start()
    {
        $this->load('VSSettingBackendController');
        //$this->load('VSLangItemBackendController');
        $this->load('VSPathBackendController');
        $this->load('VSModuleBackendController');

        $controllerName = $this->request->getControllerName();
        $actionName     = $this->request->getActionName();
        if (VSRequest::isGET()) {
            if ((strpos($controllerName, 'Admin') === false && $actionName != 'login')
                && ((empty($controllerName) && empty($actionName)) || !VSSession::adminIsLoggedIn())) {
                VSRedirect::to('admin' . SLASH . 'login');
            }
            //echo $controllerName;exit;
            if (strpos($controllerName, 'Admin') === false && VSSession::adminIsLoggedIn()) {
                VSRedirect::to('admin' . SLASH . 'index');
            }
        }
        if (!empty($controllerName) && !empty($actionName)) {
            $this->load($controllerName, $actionName);
        }
    }
}
