<?php
/**
 * Class VSController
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

        /*$trace = debug_backtrace();
        //var_dump($trace);exit;
        $className   = !empty($trace[1]['class']) ? $trace[1]['class'] : '';
        $viewName    = !empty($trace[1]['function']) ? $trace[1]['function'] : '';
        $moduleName  = VSString::getModuleName($className);
        $modelName   = VS . $moduleName . MODEL;
        $this->model = VSModel::load($modelName);*/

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

    public static function loadWithPath($className = '', $functionName = 'index', $path)
    {
        self::setPath($path);

        self::load($className, $functionName);

        self::resetPath();
    }

    public static function load($className = '', $functionName = 'index')
    {
        if (empty($className)) {
            return;
        }
        $object = 'vs' . substr($className, 2, strlen($className));
        global $object;
        if (empty(VSHelper::existClass($className))) {
            if (method_exists($className, $functionName) && !empty($$object)) {
                $$object->$functionName();
                return;
            }
        }
        $moduleName = VSString::getModuleName($className);
        $paths      = VSArray::getModulePaths($moduleName, $className);
        foreach ($paths as $value) {
            if (file_exists($value)) {
                //s($className);
                include $value;
                $GLOBALS[$object] = new $className();
                if (method_exists($className, $functionName)) {
                    //s($functionName);
                    $GLOBALS[$object]->$functionName();
                }
                return $object;
            }
        }
        return null;
    }
}
