<<<<<<< HEAD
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

    public function __construct()
    {
        
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
        // $this->view->addNav($this->lang->t('virtual_nav',"Module ảo"),'virtual');

        $requestModule = $this->request->vs(0);

        if($requestModule != 'virtual') {
            $this->__loadModule();
            return;
        }

        echo "Page not found!";
    }

    private function __getController($moduleName="") {
        return VS.ucfirst($moduleName)."PublicController";
    }

    private function __loadModule() {
        // Getting real module
        $requestModule = $this->request->vs(0);
        $realModule = $this->model->getModule($requestModule);
        if(!$realModule->isPublic() && !$realModule->isCore()) {
            echo "Page not found!";
            exit();
        }
        // Including it
        $modulePath = VSModule::getPath($realModule->getClass());
        $controllerClass = $this->__getController($realModule->getClass());
        require_once $modulePath.$controllerClass.PHP_EXT;

        $controller = new $controllerClass;
        $actionName     = VSRequest::getInstance()->getActionName();
        $actionName     = $actionName ? $actionName : 'index';
        $controller->$actionName();
    }
}
=======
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

    public function __construct()
    {

        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
        // $this->view->addNav($this->lang->t('virtual_nav',"Module ảo"),'virtual');

        $requestModule = $this->request->vs(0);

        if ($requestModule != 'virtual') {
            $this->__loadModule();
            return;
        }

        $this->error404();
    }

    private function __getController($moduleName = "")
    {
        return VS . ucfirst($moduleName) . "PublicController";
    }

    private function __loadModule()
    {
        // Getting real module
        $requestModule = $this->request->vs(0);
        $realModule    = $this->model->getModule($requestModule);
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
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
