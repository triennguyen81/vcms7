<?php

/**
 * Class VSBackendController
 * The heart of the application
 */
class VSBackendController extends VSController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $controllerName = VSRequest::getControllerName();
        $actionName     = VSRequest::getActionName();
        if (empty($controllerName) && empty($actionName)) {
            $controllerName = 'VSAdminController';
            $actionName     = 'login';
        }
        VSController::load($controllerName, $actionName);
    }
}
