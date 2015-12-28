<?php

/**
 * Class VSBackendController
 * The heart of the application
 */
class VSBackendController extends VSController
{
    private static $__instance = null;

    /**
     * getInstance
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
    }

    public function index()
    {
        VSController::getInstance()->load('VSBackendSettingController');
        VSController::getInstance()->load('VSBackendLangItemController');
        VSController::getInstance()->load('VSBackendPathController');
        VSController::getInstance()->load('VSBackendModuleController');

        $controllerName = VSRequest::getControllerName();
        $actionName     = VSRequest::getActionName();
        if (empty($controllerName) && empty($actionName)) {
            $controllerName = 'VSBackendAdminController';
            $actionName     = 'login';
        }
        VSController::getInstance()->load($controllerName, $actionName);
    }
}
