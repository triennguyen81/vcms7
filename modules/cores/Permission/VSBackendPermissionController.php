<?php
/**
 * Class VSBackendPermissionController
 */

class VSBackendPermissionController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this, 'VSPermissionModel');
    }

    public function index()
    {
        $this->view->make();
    }
}
