<?php
/**
 * Class VSControllerPublic
 */

class VSControllerPublic extends VSController
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->lang = VSLanguagePublic::getInstance();
        $this->view = VSView::getInstance($this, VS_PUBLIC_THEME_PATH);
    }

    public function home()
    {
        $this->view->render('home/index', array());
    }
}
