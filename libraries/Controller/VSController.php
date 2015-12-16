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
        $arr = array('Controller');
        foreach ($arr as $key => $value) {
            if (strpos($controlName, $value) !== false) {
                $length     = strlen(substr($controlName, -strlen($value)));
                $moduleName = substr($controlName, 2, -$length);
                $path       = array(
                    VS_CORE_PATH . $moduleName . DS . $controlName . PHP_EXT,
                    VS_EXTEND_PATH . $moduleName . DS . $controlName . PHP_EXT,
                );
                foreach ($path as $value) {
                    if (file_exists($value)) {
                        include $value;
                        $load = new $controlName();
                        if (method_exists($load, $funcName)) {
                            $load->$funcName();
                        }
                    }
                }
            }
        }
    }
}
