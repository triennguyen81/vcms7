<?php
/**
 * Class VSController
 */

class VSController
{
    private static $__instance = null;
    public $model;
    public $view;
    public $session;
    public $lang;
    public $validate;
    public $request;
    public $module;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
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
        $this->validate = VSValidate::getInstance();
        $this->request  = VSRequest::getInstance();
        $this->session  = VSSession::getInstance();
    }

    public function setMessage($msg = "")
    {
        VSSessionFlash::set('message', $msg);
    }

    public function setErrors($errorMsgs = null)
    {
        if (empty($errorMsgs)) {
            return;
        }

        $storedMsgs = VSSessionFlash::get('errors');
        if (empty($storedMsgs)) {
            $storedMsgs = array();
        }

        if (is_array($errorMsgs)) {
            $storedMsgs = array_merge($storedMsgs, $errorMsgs);
        } else {
            $storedMsgs[] = (string) $errorMsgs;
        }

        VSSessionFlash::set('errors', $storedMsgs);
    }

    public static function getClassName()
    {
        return get_called_class();
    }

    public function load($className = '', $functionName = 'index')
    {
        if (empty($className)) {
            return null;
        }
        //s($className);exit;
        $moduleName = VSString::getModuleName($className);
        $paths      = VSArray::getModulePaths($moduleName, $className);
        foreach ($paths as $value) {
            if (file_exists($value)) {
                $controller = VSLoad::getInstance()->load($className, $value);
                if (method_exists($controller, $functionName)) {
                    //s($functionName);exit;
                    $controller->$functionName();
                    //s($controller);exit;
                }
                return $controller;
            }
        }
        return null;
    }
}
