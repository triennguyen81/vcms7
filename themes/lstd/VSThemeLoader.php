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

        $supportOnlineModel = VSModel::getInstance()->load('Supportonline');
        $controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAllByDepartments());

        $articleIds = array();
        // Getting recent by specific categories
        if (VSSetting::s('article_show_recent_by_category')) {
            $categoryIds    = VSSetting::s("article_category_recent", "0");
            $limit          = VSSetting::s("article_category_recent_limit", 10);
            $articleModel   = VSModel::getInstance()->load("Article");
            $recentArticles = $articleModel->getByCategory(explode(",", $categoryIds), $limit);
            $controller->view->addGlobal('recentByCategories', $recentArticles);
            $articleIds = array_merge(array_keys($recentArticles), $articleIds);
        }

        if (VSSetting::s('article_show_category_in_detail', 1)) {
            $category = VSCategory::getInstance();
            $controller->view->addGlobal('CATEGORY', $category);
        }

        $listFiles = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $controller->view->addGlobal('rightFiles', $listFiles);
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
        $rightArticles = $articleModel->virtualFilters(array('article'))
            ->getRecent(VSSetting::s('frontpage_right_recent_limit', 3));

        $articleIds = array_merge(array_keys($recentArticles), array_keys($rightArticles));
        $listFiles  = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $controller->view->render('Frontpage/home', array(
            'recentarticles' => $recentArticles,
            'rightrecent'    => $rightArticles,
            'listFiles'      => $listFiles,
        ));
    }

    private function __initPageDetail($controller)
    {
        if (VSRequest::vs(2) == 2) {
            // Loading article model
            $articleModel = VSModel::getInstance()->load('Article');
            $listLawyers  = $articleModel->virtualFilters(array('lawyer'))->getRecent(VSSetting::s('lawyer_recent_limit', 100));
            // Getting recent articles
            $controller->view->addGlobal('listLawyers', $listLawyers);
            $controller->view->addGlobal('listImgsLawyers', VSFile::getInstance()->getRepresentative('Article', array_keys($listLawyers)));
        }

        if (VSRequest::vs(2) == 4) {
            // Loading article model
            $articleModel = VSModel::getInstance()->load('Article');
            $listLawyers  = $articleModel->getByCategory(array(23));
            // Getting recent articles
            $controller->view->addGlobal('listLawyers', $listLawyers);
            $controller->view->addGlobal('listImgsLawyers', VSFile::getInstance()->getRepresentative('Article', array_keys($listLawyers)));
        }
    }

    public function detail($controller)
    {
        if ($controller instanceof VSArticlePublicController) {
            switch (VSRequest::vs(0)) {
                case 'page':
                    $this->__initPageDetail($controller);
                    break;
            }
        }
    }
}
