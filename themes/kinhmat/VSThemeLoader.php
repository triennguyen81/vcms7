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

        // $supportOnlineModel = VSModel::getInstance()->load('Supportonline');
        //$controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAllByDepartments());

        $articleIds = array();
        // Getting recent by specific categories
        if (VSSetting::s('article_show_recent_by_category')) {
            $categoryIds  = VSSetting::s("article_category_recent", "0");
            $limit        = VSSetting::s("article_category_recent_limit", 10);
            $articleModel = VSModel::getInstance()->load("Article");

            $recentArticles = $articleModel->getByCategory(explode(",", $categoryIds), $limit);
            $controller->view->addGlobal('recentByCategories', $recentArticles);
            $articleIds = array_merge(array_keys($recentArticles), $articleIds);
            //Get article footer
            $listItemArticle = $articleModel->getItemByObject(array('supportcustomer', 'payment', 'delivery'), VSSetting::s('article_show_item_in_footer', 10));
            $controller->view->addGlobal('listItemArticle', $listItemArticle);

        }

        if (VSSetting::s('article_show_category_in_detail', 1)) {
            $category = VSCategory::getInstance();
            $controller->view->addGlobal('CATEGORY', $category);
        }
        //Get partner img
        $partnerImg = VSFile::getInstance()->getDataByListIds('Banner', 1);
        $controller->view->addGlobal('partnerImg', $partnerImg);
        //Get Cate News
        $categoryModel = VSModel::getInstance()->load("Category");
        $listCateNews  = $categoryModel->getCategoryChildren(174);
        $controller->view->addGlobal('listCateNews', $listCateNews);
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
        // $recentArticles = $articleModel->virtualFilters(array('announcement', 'services', 'news'))
        //     ->getRecent(VSSetting::s('frontpage_recent_limit', 10));
        // Getting consulting articles
        // $rightArticles = $articleModel->virtualFilters(array('article'))
        //     ->getRecent(VSSetting::s('frontpage_right_recent_limit', 3));

        // $articleIds = array_merge(array_keys($recentArticles), array_keys($rightArticles));
        //$listFiles = VSFile::getInstance()->getRepresentative('Article', $articleIds);
        $controller->view->render('Frontpage/home', array(
            // 'recentarticles' => $recentArticles,
            // 'rightrecent'    => $rightArticles,
            //'listFiles' => $listFiles,
        ));
    }
}
