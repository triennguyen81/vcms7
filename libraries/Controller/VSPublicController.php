<?php
/**
 * Class VSPublicController
 */

class VSPublicController extends VSController
{
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (!isset(self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->view = VSView::getInstance($this, VS_PUBLIC_THEME_PATH);
    }

    public function home()
    {
        $this->view->render('home/index', array());
    }
}
