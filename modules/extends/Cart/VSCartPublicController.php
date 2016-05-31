<?php
/**
 * Class VSCartPublicController
 */

class VSCartPublicController extends VSControllerPublic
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
        $this->modelProduct = VSModel::getInstance()->load('Product');
    }

    public function index()
    {
        $this->view->make();
    }
}
