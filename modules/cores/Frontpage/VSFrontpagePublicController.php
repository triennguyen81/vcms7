<?php
/**
 * Class VSFrontpagePublicController
 */

class VSFrontpagePublicController extends VSControllerPublic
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
    }

    public function home()
    {
        $articleModel = VSModel::getInstance()->load("Article");
        $limit = VSSetting::s('frontpage_recent_limit',8);
        $recentArticles = $articleModel->getRecent($limit);ddd($recentarticles);
        $this->view->make(array('recentarticles' => $recentArticles));
    }
}
