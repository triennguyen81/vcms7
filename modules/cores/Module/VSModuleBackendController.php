<?php
/**
 * Class VSModuleBackendController
 */

class VSModuleBackendController extends VSControllerBackend
{
    private static $__instance = null;
    public $model;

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
        $this->model = VSModel::getInstance()->load($this, 'VSModuleModel');
    }

    public function index() {
        $modules = $this->model->getAll();
        //echo "<pre>";var_dump($modules);exit();
        $this->view->make(array('modules' => $modules));
    }

    public function disableAdmin() {

    }

    public function enableAdmin() {

    }

    public function enablePublic() {

    }

    public function disablePublic() {

    }

    public function enable() {
        $this->model->enable();
    }

    public function disable() {
        $this->module->disable();
    }
}
