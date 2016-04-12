<?php
/**
 * Class VSThemeLoader.
 * This class go together with themes to differentiate loading for global parts or home page.
 * @category Theme
 * @package Theme
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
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
=======
        $supportOnlineModel = VSModel::getInstance()->load('Supportonline');
>>>>>>> 072779d306bb3918a5a10ab23f67faee6581228d
        $controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAll());
    }

    public function home($controller)
    {
        if (!$controller instanceof VSFrontpagePublicController) {
            throw new VSException(__METHOD__ . " - This function can be only called from VSFrontpagePublicController");
        }

        // Loading article model
        $articleModel = VSModel::getInstance()->load("Article");
        $productModel = VSModel::getInstance()->load("Product");
        // Getting setting
        $limit          = VSSetting::s('frontpage_recent_limit', 10);
        $categoryId     = VSSetting::s('frontpage_article_category', 3);
        $recentArticles = $articleModel->getRecent($categoryId, $limit);
        $recentProducts = $productModel->getRecent($categoryId, $limit);
        $listid         = $productModel->getIdProduct($categoryId, $limit);
        $imageUrl       = array();
        $img            = VSFile::getInstance()->getRepresentative('Product', $listid);
        foreach ($img as $k => $item) {
            $imageUrl[$k] = $item->getImageUrl();
        }

        $controller->view->render('Frontpage/home', array('recentarticles' => $recentArticles, 'recentproducts' => $recentProducts));
    }
}
