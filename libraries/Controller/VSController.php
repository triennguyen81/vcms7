<?php
/**
 * Class VSController
 * A library class for controller in VCMS MVC model. This contain method common
 * used for both Back-end and Front-end controller.
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSController
{
    private static $__instance       = null;
    /**
     * Model
     * @var VSModel
     * @see /libraries/Model
     */
    public $model;
    /**
     * View, using Twig to render template.
     * @var VSView
     * @see /libraries/View
     */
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

    /**
     * Generate captcha html.
     */
    public function captcha()
    {
        $captcha = VSCaptcha::create();
        $width = $this->request->get('w');
        if(empty($width)) $width = 145;

        echo '<img width="'.$width.'" src="'.$captcha->imageURL().'" />';
    }

    /**
     * Set a successfull message.
     * @param  string $msg   - Message.
     * @param  string $title - Title.
     */
    public function setMessage($msg = "", $title = "")
    {
        VSSessionFlash::set('message', $msg);
        VSSessionFlash::set('messageTitle', $title);
    }

    /**
     * Set errors messages.
     * @param  mixed $errorMsgs - String of message or array contain list of messages.
     */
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
            $storedMsgs += $errorMsgs;
        } else {
            // Not an array
            $storedMsgs[] = (string) addslashes($errorMsgs);
        }

        VSSessionFlash::set('errors', $storedMsgs);
    }

    public static function getClassName()
    {
        return get_called_class();
    }

    /**
     * Parse a class name to Controller name.
     * @param  string $className
     * @return string
     */
    public static function parse($className = "")
    {
        $moduleName = VSModule::parse($className);

        if (defined('VS_ADMIN')) {
            return VS . $moduleName . BACKEND . CONTROLLER;
        }

        return VS . $moduleName . FRONTEND . CONTROLLER;
    }

    /**
     * Get controller path.
     * @param  string $className - Class name to get its path.
     * @return string
     */
    private static function __getPath($className = "")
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

        $path = self::__getPath($className);
        if ($path === false) {
            throw new VSException(__METHOD__ . " - Could not locate module path");
        }

        $controllerName = self::parse($className);
        $controller     = VSLoad::getInstance()->load($controllerName, $path);
        // Call pre-module process
        if(method_exists($controller,'init')) $controller->init();
        // Remove method exists to let VSController::processCall invoke
        if($controller instanceof VSVirtualPublicController) return $controller;

        $controller->$functionName();

        return $controller;
    }

}
