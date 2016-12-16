
<?php
/**
 * Class VSVirtualPublicController
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSVirtualPublicController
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

        // parent::__construct();
        $this->model = VSModel::getInstance()->load($this);

        $requestModule = VSRequest::vs(0);

        if ($requestModule != 'virtual') {
            // $this->init();
            $this->__loadModule();
            return;
        }

        $this->error404();
    }

    public function init() {
        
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
        $requestModule = VSRequest::vs(0);
        $virtualModule    = $this->model->getByClass($requestModule);
        // Including it
        // $modulePath      = VSModule::getPath($virtualModule->getParentClass());
        $controllerClass = $this->__getController($virtualModule->getParentClass());
        // require_once $modulePath . $controllerClass . PHP_EXT;

        $actionName = VSRequest::getInstance()->getActionName();
        $actionName = $actionName ? $actionName : 'index';
        VSController::getInstance()->load($controllerClass,$actionName);
    }
}
