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

    public static $loadPath = '';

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

    public static function setPath($path)
    {
        $path = !isset($path[2]) ? CONTROLLERS_PATH : $path;

        self::$loadPath = $path;
    }

    public static function resetPath()
    {
        self::$loadPath = CONTROLLERS_PATH;
    }

    public static function getPath()
    {
        $path = !isset(self::$loadPath[2]) ? CONTROLLERS_PATH : self::$loadPath;

        self::$loadPath = $path;

        return $path;
    }

    public static function loadWithPath($controlName = '', $funcName = 'index', $path)
    {
        self::setPath($path);

        self::load($controlName, $funcName);

        self::resetPath();
    }

    public static function load($controlName = '', $funcName = 'index')
    {
        // $funcOfController = '';

        if (preg_match('/(\w+)\@(\w+)/i', $controlName, $matchesName)) {
            $controlName = $matchesName[1];

            // $funcOfController = $matchesName[2];

            $funcName = $matchesName[2];
        }

        // $path = CONTROLLERS_PATH . $controlName . '.php';
        $path = self::getPath() . $controlName . '.php';

        if (!file_exists($path)) {
            Response::headerCode(404);

            Log::warning('Controller <b>' . $controlName . '</b> not exists.');

        }

        include $path;

        if (preg_match('/.*?\/(\w+)$/i', $controlName, $matches)) {
            $controlName = $matches[1];
        }

        $load = new $controlName();

        if (!isset($funcName[0])) {
            $funcName = 'index';
        }

        $funcName = ($funcName == 'index') ? $funcName : 'get' . ucfirst($funcName);

        if (!method_exists($load, $funcName)) {
            Response::headerCode(404);

            Log::warning('Function <b>' . $funcName . '</b> not exists inside controller <b>' . $controlName . '</b> .');

        }

        $load->$funcName();

    }
}
