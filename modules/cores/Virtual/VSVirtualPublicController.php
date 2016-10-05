
<?php
/**
 * Class VSVirtualPublicController
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSVirtualPublicController extends VSControllerPublic
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * PHP class constructor.
     */
    public function __construct()
    {

        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);

        $requestModule = $this->request->vs(0);

        if ($requestModule != 'virtual') {
            $this->init();
            $this->__loadModule();
            return;
        }

        $this->error404();
    }

    /**
     * Get controller name by module name.
     * @param  string $moduleName - Module name to get its controller.
     * @return string - Controller name.
     */
    private function __getController($moduleName = "")
    {
        return VS . ucfirst($moduleName) . "PublicController";
    }

    /**
     * Run virtual module based on real module (its parent).
     */
    private function __loadModule()
    {
        // Getting real module
        $requestModule = $this->request->vs(0);
        $realModule    = $this->model->getByClass($requestModule);
        if (!$realModule->isPublic() && !$realModule->isCore()) {
            $this->error404();
        }
        // Including it
        $modulePath      = VSModule::getPath($realModule->getClass());
        $controllerClass = $this->__getController($realModule->getClass());
        require_once $modulePath . $controllerClass . PHP_EXT;

        $controller = new $controllerClass;
        $actionName = VSRequest::getInstance()->getActionName();
        $actionName = $actionName ? $actionName : 'index';
        $controller->$actionName();
    }
}
