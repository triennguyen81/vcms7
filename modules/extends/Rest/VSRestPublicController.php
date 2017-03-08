<?php
/**
 * Class VSRestBackendController
 * @category Module
 * @package Rest
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."VSRest.php";

class VSRestPublicController extends VSControllerPublic
{
    private static $__instance = null;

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

    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);

        $this->__run();
    }

    private function __getRestController($module = "")
    {
        if (empty($module)) {
            throw new VSException(__METHOD__." - Rest module is empty");
        }

        $path       = VS_MODULES_PATH . "rest" . DS;
        $moduleName = ucfirst($module);
        $class      = VS . $moduleName . CONTROLLER;

        $restModulePath = $path . VSString::toUpper($moduleName) . DS . $class . PHP_EXT;
        if(!VSFile::exists($restModulePath)) {
            throw new VSException(__METHOD__." - Rest file not found: ".$restModulePath);
        }

        require_once $restModulePath;
        if(!class_exists($class)) {
            throw new VSException(__METHOD__." - Rest class does not exists: ".$class);
        }

        $controller = new $class;

        return $controller;
    }

    /**
     * Get REST action name.
     * @return string - Action name or NULL.
     */
    private function __getAction() {
        if(empty($this->request->vs(2))) {
            throw new VSException(__METHOD__." - Empty method");
        }

        $actionName = $this->request->vs(2);
        if ($this->request->method() == POST) {
            $actionName = 'post' . ucfirst($actionName);
        }

        return $actionName;
    }

    private function __run()
    {
        $moduleName     = $this->request->vs(1);

        try {
            $restController = $this->__getRestController($moduleName);
            $action = $this->__getAction();
            if(!method_exists($restController, $action)) {
                throw new VSException(__METHOD__." - Rest method does not exist");
            }
        }
        catch(VSException $e) {
            // Need to do REST log here
            $result = array(
                'status' => false,
                'code' => 101,
                'message' => "Bad request: Unsupported method",
                'log' => $e->message(),
                'data' => null
            );

            VSRest::response($result);
        }

        $result = $restController->$action();
        VSRest::response($result);
    }
}
