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
        $this->modelCategory = VSModel::getInstance()->load("Category");
        $this->modelProduct  = VSModel::getInstance()->load("Product");
        $this->modelLabel    = VSModel::getInstance()->load('Label');
    }

    public function globalLoad($controller)
    {
        if (!$controller instanceof VSControllerPublic) {
            throw new VSException(__METHOD__ . " - This function can be only called from class inherit VSControllerPublic");
        }

        $supportOnlineModel = VSModel::getInstance()->load('Supportonline');
        $controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAll());

        $moduleClass = get_class($controller);
        $moduleName  = VSModule::parse($moduleClass);
        // ddd($moduleName);
        if ($moduleName == 'Product') {
            $categoryIds = array();
            $cateProduct = $this->modelCategory->getModuleCategories('Product');
            array_shift($cateProduct);

            foreach ($cateProduct as $cate) {
                $categoryIds[] = $cate->getId();
            }

            $special   = $this->modelProduct->getProductByLabel('Product', 8);
            $listFiles = VSFile::getInstance()->getRepresentative('Product', array_keys($special));
            $listIcons = VSFile::getInstance()->getRepresentative('category_icon', $categoryIds);

            $controller->view->addGlobal('cateProducts', $cateProduct);
            $controller->view->addGlobal('specials', $special);
            $controller->view->addGlobal('listFilesSpecials', $listFiles);
            $controller->view->addGlobal('listIconsCategories', $listIcons);
        }

        $controller->view->addGlobal('moduleName', $moduleName);
    }

    public function home($controller)
    {

        if (!$controller instanceof VSFrontpagePublicController) {

            throw new VSException(__METHOD__ . " - This function can be only called from VSFrontpagePublicController");

        }

        // Loading article model
        $productModel = VSModel::getInstance()->load("Product");

        $cateProducts = $this->modelCategory->getModuleCategories('Product');
        $cateIds      = array_keys($cateProducts);
        $listFiles    = VSFile::getInstance()->getRepresentative('Category', $cateIds);
        array_shift($cateProducts); // remove root cate

        $banners  = VSFile::getInstance()->getDataByListIds('Banner', 1);
        $partners = VSFile::getInstance()->getDataByListIds('Banner', 2);

        // Getting setting

        /* $limit          = VSSetting::s('frontpage_recent_limit', 10);

        $categoryId     = VSSetting::s('frontpage_article_category', 3);

        $recentArticles = $articleModel->getRecent($categoryId, $limit);

        $recentProducts = $productModel->getRecent($categoryId, $limit);

        $listid         = $productModel->getIdProduct($categoryId, $limit);

        $imageUrl       = array();

        $img            = VSFile::getInstance()->getRepresentative('Product', $listid);

        foreach ($img as $k => $item) {

        $imageUrl[$k] = $item->getImageUrl();

        }
         */
        $controller->view->render('Frontpage/home', array(
            'banners'      => $banners,
            'partners'     => $partners,
            'cateProducts' => $cateProducts,
            'listFiles'    => $listFiles,
        ));

    }

}
