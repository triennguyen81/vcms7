<?php
/**
 * Class VSController
 */

class VSController
{
    private static $__instance = null;
    public $model;
    public $view;
    public static $loadPath = '';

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

    /**
     * Construct the (base) controller. This happens when a real controller is constructed, like in
     * the constructor of IndexController when it says: parent::__construct();
     */
    public function __construct()
    {
        /*//Setting
        VSModel::getInstance()->load($this, 'VSSettingModel', 'init');
        VSModel::getInstance()->load($this, 'VSSettingGroupModel');
        //Lang
        VSModel::getInstance()->load($this, 'VSLangItemModel', 'init');
        //Path
        VSModel::getInstance()->load($this, 'VSPathModel');
        //Module
        VSModel::getInstance()->load($this, 'VSModuleModel');*/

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

    public function load($className = '', $functionName = 'index')
    {
        if (empty($className)) {
            return;
        }
        $object = VSString::getObjectName($className);
        if (empty(VSHelper::existClass($className))) {
            if (method_exists($className, $functionName) && !empty($GLOBALS[$object])) {
                $GLOBALS[$object]->$functionName();
                return;
            }
        }
        $moduleName = VSString::getModuleName($className);
        $paths      = VSArray::getModulePaths($moduleName, $className);
        foreach ($paths as $value) {
            if (file_exists($value)) {
                //s($className);
                include $value;
                $GLOBALS[$object] = new VSLoad($className, $value);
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
