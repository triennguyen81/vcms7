<<<<<<< HEAD
<?php
/**
 * Class VSController
 */

class VSController
{
    private static $__instance       = null;
    private static $__controllerName = null;
    public $model;
    public $view;
    public $session;
    public $lang;
    public $validate;
    public $request;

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
        if (VSRequest::method() == 'POST') {
            $this->validate = VSValidate::getInstance();
        }

        $this->request = VSRequest::getInstance();
        $this->session = VSSession::getInstance();
        $this->setting = VSSetting::getInstance();
    }

    public function setMessage($msg = "", $title = "")
    {
        VSSessionFlash::set('message', $msg);
        VSSessionFlash::set('messageTitle', $title);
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
            array_map('addslashes', $errorMsgs);
            $storedMsgs = array_merge($storedMsgs, $errorMsgs);
        } else {
            $storedMsgs[] = (string) addslashes($errorMsgs);
        }

        VSSessionFlash::set('errors', $storedMsgs);
    }

    public static function getClassName()
    {
        return get_called_class();
    }

    public static function parse($className = "")
    {
        $moduleName = VSModule::parse($className);

        if (defined('VS_ADMIN')) {
            return VS . $moduleName . BACKEND . CONTROLLER;
        }

        return VS . $moduleName . FRONTEND . CONTROLLER;
    }

    public static function getPath($className = "")
    {
        $modulePath = VSModule::getPath($className);
        if ($modulePath === false) {
            return false;
        }

        return $modulePath . self::parse($className) . PHP_EXT;
    }

    /**
     * Loading controller.
     * @param $className (string) - Class name to identify controller.
     * @param $functionName (string) - Function to call when controller loaded.
     * @return VSController - instance of VSController.
     */
    public function load($className = '', $functionName = 'index')
    {
        if (empty($className)) {
            throw new VSException(__METHOD__ . " - Class name cannot be empty to load controller");
        }

        $path = self::getPath($className);
        if ($path === false) {
            throw new VSException(__METHOD__ . " - Could not locate module path");
        }

        $controllerName = self::parse($className);
        $controller     = VSLoad::getInstance()->load($controllerName, $path);
        if (method_exists($controller, $functionName)) {
            $controller->$functionName();
        }

        return $controller;
    }
}
=======
<?php
/**
 * Class VSController
 */

class VSController
{
    private static $__instance       = null;
    private static $__controllerName = null;
    public $model;
    public $view;
    public $session;
    public $lang;
    public $validate;
    public $request;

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
        if (VSRequest::method() == 'POST') {
            $this->validate = VSValidate::getInstance();
        }

        $this->request = VSRequest::getInstance();
        $this->session = VSSession::getInstance();
        $this->setting = VSSetting::getInstance();
    }

    public function setMessage($msg = "", $title = "")
    {
        VSSessionFlash::set('message', $msg);
        VSSessionFlash::set('messageTitle', $title);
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
            array_map('addslashes', $errorMsgs);
            $storedMsgs = array_merge($storedMsgs, $errorMsgs);
        } else {
            $storedMsgs[] = (string) addslashes($errorMsgs);
        }

        VSSessionFlash::set('errors', $storedMsgs);
    }

    public static function getClassName()
    {
        return get_called_class();
    }

    public static function parse($className = "")
    {
        $moduleName = VSModule::parse($className);

        if (defined('VS_ADMIN')) {
            return VS . $moduleName . BACKEND . CONTROLLER;
        }

        return VS . $moduleName . FRONTEND . CONTROLLER;
    }

    public static function getPath($className = "")
    {
        $modulePath = VSModule::getPath($className);
        if ($modulePath === false) {
            return false;
        }

        return $modulePath . self::parse($className) . PHP_EXT;
    }

    /**
     * Loading controller.
     * @param $className (string) - Class name to identify controller.
     * @param $functionName (string) - Function to call when controller loaded.
     * @return VSController - instance of VSController.
     */
    public function load($className = '', $functionName = 'index')
    {
        if (empty($className)) {
            throw new VSException(__METHOD__ . " - Class name cannot be empty to load controller");
        }

        $path = self::getPath($className);
        if ($path === false) {
            throw new VSException(__METHOD__ . " - Could not locate module path");
        }

        $controllerName = self::parse($className);
        $controller     = VSLoad::getInstance()->load($controllerName, $path);

        $controller->$functionName();

        return $controller;
    }

}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
