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

    public function disableAdmin() {echo "go here";
        // $this->model->disableAdmin();
    }

    public function enableAdmin() {
        $this->model->enableAdmin();
    }

    public function enablePublic() {
        $this->model->enablePublic();
    }

    public function disablePublic() {
        $this->model->disablePublic();
    }

    public function enable() {
        $this->model->enable();
    }

    public function disable() {
        $this->model->disable();
    }
}
