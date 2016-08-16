<?php
/**
 * Class VSFrontpageBackendController
 * @category Module
 * @package Frontpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSFrontpageBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private static $modeModule = null;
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
        $modeModule = VSModule::getInstance();
        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        VSRedirect::to(VSSetting::s('admin_home_page_url', 'admin'));
        //$this->view->make();
        /*$countModule = VSModule::getInstance()->getCountAll();
    $countUserAdmin = VSAdmin::getInstance()->getCountAll();
    $this->view->render("Frontpage/dashboardIndex",array('totalModule' => $countModule, 'totalNew'=>250,'totalOrder'=>300,'totalUser'=>$countUserAdmin));*/
    }
}
