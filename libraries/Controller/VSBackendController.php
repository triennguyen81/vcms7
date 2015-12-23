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
        $controlName = 'VSAdminController';
        $vs          = VSRequest::get('vs');
        if (!empty($vs)) {
            //echo $vs;exit;
            VSController::load(VS . $vs . CONTROLLER);
            exit;
        }
        VSController::load($controlName, 'login');
    }
}
