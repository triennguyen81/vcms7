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

        $trace = debug_backtrace();
        //s($trace);
        $className   = !empty($trace[1]['class']) ? $trace[1]['class'] : '';
        $viewName    = !empty($trace[1]['function']) ? $trace[1]['function'] : '';
        $moduleName  = VSString::getModuleName($className);
        $modelName   = VS . $moduleName . 'Model';
        $this->model = VSModel::load($modelName);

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

    public static function loadWithPath($className = '', $funcName = 'index', $path)
    {
        self::setPath($path);

        self::load($className, $funcName);

        self::resetPath();
    }

    public static function load($className = '', $funcName = 'index')
    {
        $moduleName = VSString::getModuleName($className);
        $paths      = VSArray::getModulePaths($moduleName, $className);
        foreach ($paths as $value) {
            if (file_exists($value)) {
                include $value;
                $load = new $className();
                if (method_exists($load, $funcName)) {
                    $load->$funcName();
                }
                return $load;
            }
        }
        return null;
    }
}
