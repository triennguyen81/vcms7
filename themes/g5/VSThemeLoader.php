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
        $this->modelCateObj    = VSModel::getInstance()->load('VSCategoryModel','CategoryObject');
        $this->modelFile     = VSFile::getInstance();
    }

    public function globalLoad($controller)
    {
        if (!$controller instanceof VSControllerPublic) {
            throw new VSException(__METHOD__ . " - This function can be only called from class inherit VSControllerPublic");
        }

        $supportOnlineModel = VSModel::getInstance()->load('SupportOnline');
        $controller->view->addGlobal('listSupportonline', $supportOnlineModel->getAll());

        $moduleClass = get_class($controller);
        $moduleName  = VSModule::parse($moduleClass);
        // ddd($moduleName);
            $categoryIds = array();
            $cateProduct = $this->modelCategory->getModuleCategories('Product');

            array_shift($cateProduct);

            foreach ($cateProduct as $cate) {
                $categoryIds[] = $cate->getId();
            }

            // $listFiles = $this->modelFile->getRepresentative('Product', array_keys($special));
            $listIcons = $this->modelFile->getRepresentative('category_icon', $categoryIds);

            $controller->view->addGlobal('cateProducts', $cateProduct);
            // $controller->view->addGlobal('specials', $special);
            // $controller->view->addGlobal('listFilesSpecials', $listFiles);
            $controller->view->addGlobal('listIconsCategories', $listIcons);

        $controller->view->addGlobal('moduleName', $moduleName);
    }

    public function home($controller)
    {
        // if ($controller instanceof VSFrontpagePublicController) {
        //     $cateProducts      = $this->modelCategory->getModuleCategories('Product');
        //     $special           = $this->modelProduct->getProductByLabel('Product', 8, VSSetting::s('home_product_limit', 10));
        //     $listFiles         = $this->modelFile->getRepresentative('Category', array_keys($cateProducts));
        //     $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));
        //     $banners           = $this->modelFile->getDataByListIds('Banner', 1);
        //     $partners          = $this->modelFile->getDataByListIds('Banner', 2);

        //     array_shift($cateProducts); // remove root cate

        //     $controller->view->render('Frontpage/home', array(
        //         'banners'           => $banners,
        //         'partners'          => $partners,
        //         'cateProducts'      => $cateProducts,
        //         'specials'          => $special,
        //         'listFiles'         => $listFiles,
        //         'listFilesSpecials' => $listFilesSpecials,
        //     ));
        // }
        if ($controller instanceof VSFrontpagePublicController) {
        $cateProducts     = $this->modelCategory->getModuleCategories('Product');

        foreach ($cateProducts as $key => $value) {
            $value->listPro = $this->modelProduct->getByCategory(array($key),8);
            $value->listFiles = $this->modelFile->getRepresentative('Product', array_keys($value->listPro));
        }

        // $listProducts       = $this->modelProduct->getAll();
        // $cateobj=$this->modelCateObj->getAllByCateObj('Product');
        

        $special           = $this->modelProduct->getProductByLabel('Product', 5, VSSetting::s('home_product_limit', 8));

        $newProduct = $this->modelProduct->getRecent('Product', VSSetting::s('home_product_limit', 8));
        $listFilesNewProduct = $this->modelFile->getRepresentative('Product', array_keys($newProduct));
          
        $listFiles         = $this->modelFile->getRepresentative('Category', array_keys($cateProducts));
        $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));
        $banners           = $this->modelFile->getDataByListIds('Banner', 1);
        // ddd($banners);
        $partners          = $this->modelFile->getDataByListIds('Banner', 2);

        $recentArticles    = $this->modelArticle->virtualFilters(array('news'))
                             ->getRecent(VSSetting::s('news_home_limit', 1));

        $recentArticlesNews    = $this->modelArticle->virtualFilters(array('news'))
                             ->getRecent(VSSetting::s('home_news_limit', 10)); 
                    
        $newsCate          = $this->modelArticle->getByCategory(array(13),1);
        $listFilesArticle  = $this->modelFile->getRepresentative('Article', array_keys($newsCate));

        $newsCateSidebar          = $this->modelArticle->getByCategory(array(13),10);
        $listFilesArticleSidebar  = $this->modelFile->getRepresentative('Article', array_keys($newsCateSidebar));

        $listFilesArticlenews  = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
        $listFilesArticlenewssidebar  = $this->modelFile->getRepresentative('Article', array_keys($recentArticlesNews));
        
        
        array_shift($cateProducts); // remove root cate

        $controller->view->render('Frontpage/home', array(
            'banners'           => $banners,
            'partners'          => $partners,
            'cateProducts'      => $cateProducts,
            'specials'          => $special,
            'listFiles'         => $listFiles,
            'listFilesSpecials' => $listFilesSpecials,
            'newProduct'        => $newProduct,
            'listFilesNewProduct' => $listFilesNewProduct,
            'listFilesArticle'  => $listFilesArticle,
            'recentArticles'    => $recentArticles,
            'newsCate'          => $newsCate,
            'recentArticlesNews'=> $recentArticlesNews,
            'listFilesArticlenews'    => $listFilesArticlenews,
            'listFilesArticlenewssidebar'=> $listFilesArticlenewssidebar,
            'newsCateSidebar'=> $newsCateSidebar,
            'listFilesArticleSidebar'=> $listFilesArticleSidebar,
        ));
    }
    }

    public function category($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductCategory();
        }
    }

    private function __initProductCategory()
    {
        $id            = intval(VSRequest::vs(2));
        $categoryModel = VSModel::getInstance()->load('Category');

        $categoryModel->setDataSetting(VSSetting::s('product_category_data', 1));

        try {
            $category = $categoryModel->getItem($id);
        } catch (VSException $e) {
            $controller->error404();
        }
        // ddd($category);
        $titleTagSuffix = $controller->lang->t('global_title_tag_suffix', ' | Vina Rèm');
        $categoryDesc   = VSString::limitWords(strip_tags($category->getData()->getContent()), 30);
        $categoryTitle  = $category->getTitleTag() ? $category->getTitleTag() : $category->getTitle();

        $controller->view->setTitle($category->getTitle());
        $controller->view->setTitleTag($categoryTitle . $titleTagSuffix);
        $controller->view->setMetaDescription($categoryDesc);
        $controller->view->setMetaKeyword($category->getKeyword() ? $category->getKeyword() : $category->getTitle());

        return;
    }
}
