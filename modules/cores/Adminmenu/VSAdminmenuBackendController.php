<?php
/**
 * Class VSMenuBackendController
 */

class VSAdminmenuBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this, 'VSAdminmenuModel');
    }

    public function index()
    {
        $menus = $this->model->getAll();

        $this->view->make(array('menus' => $menus));
    }

    public function postIndex() {
        echo "<pre>";var_dump($this->request->post());
    }
}
