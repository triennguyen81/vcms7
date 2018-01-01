<?php
/**
 * Class VSMenuPublicController
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1.1
 * @since VCMS 7.5, Menu 1.1.1
 */

class VSMenuPublicController extends VSControllerPublic
{
    private static $__instance = null;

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
        $this->model = VSModel::load($this);
        $this->view->addNav($this->lang->t('menu_nav', 'Sơ đồ website'));
    }

    /**
     * Render index page.
     */
    public function index()
    {
        $this->view->make();
    }
}
