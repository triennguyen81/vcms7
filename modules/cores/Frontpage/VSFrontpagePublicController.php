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
        $this->view->make(array('recentarticles' => $recentArticles, 'recentproducts' => $recentProducts, 'imageurl' => $imageUrl));
    }
}
