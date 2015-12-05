<?php

/**
 * This is the "base controller class". All other "real" controllers extend this class.
 * Whenever a controller is created, we also
 * 1. initialize a session
 * 2. check if the user is not logged in anymore (session timeout) but has a cookie
 */
class VSController
{
    public $model;

    /** @var View View The view object */
    public $view;

    /**
     * Construct the (base) controller. This happens when a real controller is constructed, like in
     * the constructor of IndexController when it says: parent::__construct();
     */
    public function __construct()
    {
        // always initialize a session
        VSSession::init();

        // check session concurrency
        VSAuth::checkSessionConcurrency();

        // user is not logged in but has remember-me-cookie ? then try to login with cookie ("remember me" feature)
        if (!VSSession::userIsLoggedIn() and VSRequest::cookie('remember_me')) {
            header('location: ' . VSConfig::get('URL') . 'login/loginWithCookie');
        }

        $this->model = new VSModel();
        // create a view object to be able to use it inside a controller, like $this->view->render();
        $this->view = new VSView();
    }
}
