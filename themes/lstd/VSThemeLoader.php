<?php

class VSThemeLoader
{
    private static $__instance;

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

    private function __construct()
    {
    }

    public function globalLoad($controller)
    {
        if (!$controller instanceof VSControllerPublic) {
            throw new VSException(__METHOD__ . " - This function can be only called from class inherit VSControllerPublic");
        }

<<<<<<< HEAD
        $supportOnlineModel = VSModel::getInstance()->load('VSSupportonlineModel');
        $controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAllByDepartments());
=======
        $supportOnlineModel = VSModel::getInstance()->load('Supportonline');
        $controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAll());
>>>>>>> dd82529b17f0b2977577ebe500d8868747e89272
    }

    public function home($controller)
    {
        if (!$controller instanceof VSFrontpagePublicController) {
            throw new VSException(__METHOD__ . " - This function can be only called from VSFrontpagePublicController");
        }

        // Loading article model
        $articleModel = VSModel::getInstance()->load("Article");
        // Getting recent articles
        $recentArticles = $articleModel->virtualFilters(array('announcement', 'services', 'news'))
            ->getRecent(VSSetting::s('frontpage_recent_limit', 10));
        // Getting consulting articles
        $rightArticles = $articleModel->virtualFilters('consulting')
            ->getRecent(VSSetting::s('frontpage_right_recent_limit', 3));

        $articleIds = array_merge(array_keys($recentArticles), array_keys($rightArticles));
        $listFiles  = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $controller->view->render('Frontpage/home', array(
            'recentarticles' => $recentArticles,
            'rightrecent'    => $rightArticles,
            'listFiles'      => $listFiles,
        ));
    }
}
