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
        $this->modelArticle  = VSModel::getInstance()->load("Article");
        $this->modelLabel    = VSModel::getInstance()->load('Label');
        $this->modelFile     = VSFile::getInstance();
    }

    public function globalLoad($controller)
    {
        if (!$controller instanceof VSControllerPublic) {
            throw new VSException(__METHOD__ . " - This function can be only called from class inherit VSControllerPublic");
        }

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
            $listFiles = $this->modelFile->getRepresentative('Product', array_keys($special));
            $listIcons = $this->modelFile->getRepresentative('category_icon', $categoryIds);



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

        $cateFactory       = $this->modelCategory->getModuleCategories('Factory');
        array_shift($cateFactory);
        $keys=array();
        foreach ($cateFactory as $key => $value) {
            $keys[]=$value->getId();
        }
        // array_shift($keys); // remove root cate
        $listFilesFactory  = $this->modelFile->getRepresentative('Category', $keys);    

        $special           = $this->modelProduct->getProductByLabel('Product', 6, VSSetting::s('home_product_limit', 4));
        $listFiles         = $this->modelFile->getRepresentative('Category', array_keys($cateProducts));
        $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));

        $banners           = $this->modelFile->getDataByListIds('Banner', 1);
        $avatarAbout       = reset($this->modelFile->getDataByListIds('Banner', 2));
        $avatarOutlets     = reset($this->modelFile->getDataByListIds('Banner', 4));
        $avatarOutletsCheck= reset($this->modelFile->getDataByListIds('Banner', 5));
        $recentArticles    = $this->modelArticle->virtualFilters(array('news'))
                             ->getRecent(VSSetting::s('news_home_limit', 3));

        $newsCate          = $this->modelArticle->getByCategory(array(19),3);
        $listFilesArticlenews  = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
        $listFilesArticle  = $this->modelFile->getRepresentative('Article', array_keys($newsCate));

        $controller->view->render('Frontpage/home', array(
            'banners'           => $banners,
            'avatarAbout'       => $avatarAbout,
            'avatarOutlets'     => $avatarOutlets,
            'avatarOutletsCheck'=> $avatarOutletsCheck,
            'partners'          => $partners,
            'cateFactory'       => $cateFactory,
            'specials'          => $special,
            'listFiles'         => $listFiles,
            'listFilesSpecials' => $listFilesSpecials,
            'listFilesFactory'  => $listFilesFactory,
            'newsCate'          => $newsCate,
            'listFilesArticle'  => $listFilesArticle,
            'recentArticles'    => $recentArticles,
            'listFilesArticlenews'    => $listFilesArticlenews,
        ));
    }
}
