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
        $this->modelBanner   = VSModel::getInstance()->load('Banner');
        $this->modelFile     = VSFile::getInstance();
        
    }

    public function globalLoad($controller)
    {
        if (!$controller instanceof VSControllerPublic) {
            throw new VSException(__METHOD__ . " - This function can be only called from class inherit VSControllerPublic");
        }
        $listBanner = $this->modelBanner->getAll();
        foreach($listBanner as $value) { 
            $value->listFiles = $this->modelFile->getDataByListIds('Banner', $value->getId());
        }
        $getChildCat = $this->modelCategory->getModuleCategories('product');
        array_shift($getChildCat);

        $listPartner = $this->modelFile->getDataByListIds('Banner', 5);
        $moduleClass = get_class($controller);
        $moduleName  = VSModule::parse($moduleClass);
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
        $controller->view->addGlobal('langCode', VSLanguagePublic::getInstance()->getLanguage()->getCode());
        $controller->view->addGlobal('moduleName', $moduleName);
        $controller->view->addGlobal('minBirthYear', intval(date('Y')) - 100);
        $controller->view->addGlobal('maxBirthYear', intval(date('Y')) - 1);
        $controller->view->addGlobal('listBanner', $listBanner);
        $controller->view->addGlobal('listPartner', $listPartner);
        $controller->view->addGlobal('childCatMenu', $getChildCat);
               
    }

    public function home($controller)
    {
        if ($controller instanceof VSFrontpagePublicController) {
            $cateProduct      = $this->modelCategory->getModuleCategories('Product');
            $listFilesCateProduct = $this->modelFile->getRepresentative('category', array_keys($cateProduct));
            array_shift($cateProduct);
            $itemArticle = $this->modelArticle->getItem(6);

            $listFilesFactory     = $this->modelFile->getRepresentative('Category', array_keys($cateFactory));
            $special              = $this->modelProduct->getProductByLabel('Product', 6, VSSetting::s('home_product_limit', 10));
            $listFilesSpecials    = $this->modelFile->getRepresentative('Product', array_keys($special));
            $recentArticles       = $this->modelArticle->virtualFilters(array('news'))->getRecent(VSSetting::s('news_home_limit', 3));
            $newsCate             = $this->modelArticle->getByCategory(array(19), 3);
            $listFilesArticlenews = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
            $listFilesArticle     = $this->modelFile->getRepresentative('Article', array_keys($newsCate));

            $solution       = $this->modelArticle->virtualFilters(array('solution'))->getRecent(VSSetting::s('solution_home_limit', 6));
            $listFilesArticleSolution = $this->modelFile->getRepresentative('Article', array_keys($solution));

            $partners          = $this->modelFile->getDataByListIds('Banner', 5);

            $controller->view->setTitleTag($controller->lang->t('home_title_tag', 'Công ty TNHH XD – TM Hải Tâm PoolSpa Vietnam'));
            $controller->view->setMetaDescription($controller->lang->t('home_meta_description', 'Công ty CP Vina Rèm là một Công ty hàng đầu về các sản phẩm nội thất màn rèm cửa cao cấp. Chuyên tư vấn thiết kế màn rèm cao cấp các loại từ phong cách cổ điển đến hiện đại cho các công trình: Biệt thự, khách sạn, resort, nhà phố, căn hộ ...'));
            $controller->view->setMetaKeyword($controller->lang->t('home_meta_keyword', 'sản phẩm nội thất, màn rèm rửa cao cấp, rèm cửa, màn cửa'));
            if(VSLanguagePublic::getInstance()->getLanguage()->getCode()=='vi')
                $bannerhome=$this->modelFile->getDataByListIds('Banner', 1);
            if(VSLanguagePublic::getInstance()->getLanguage()->getCode()=='en')
                $bannerhome=$this->modelFile->getDataByListIds('Banner', 12);
            $controller->view->render('Frontpage/home', array(
                'banners'              => $bannerhome,
                'avatarAbout'          => $this->modelFile->getRepresentative('Banner', array(2)),
                'avatarOutlets'        => $this->modelFile->getRepresentative('Banner', array(4)),
                'avatarOutletsCheck'   => $this->modelFile->getRepresentative('Banner', array(5)),
                'cateFactory'          => $cateFactory,
                'specials'             => $special,
                'listFilesSpecials'    => $listFilesSpecials,
                'listFilesFactory'     => $listFilesFactory,
                'newsCate'             => $newsCate,
                'listFilesArticle'     => $listFilesArticle,
                'recentArticles'       => $recentArticles,
                'listFilesArticlenews' => $listFilesArticlenews,
                'solution'             => $solution,
                'listFilesArticleSolution' => $listFilesArticleSolution,
                'partners'             => $partners,
                'cateProduct'          => $cateProduct,
                'listFilesCateProduct' => $listFilesCateProduct,
            ));
        } else {
            $controller->error404();
        }
    }
    private function __initCatalogueIndex($controller)
    {
        $category = $this->modelCategory->getModuleCategories(VSRequest::vs(0));
        array_shift($category);
        $category =reset($category);
        VSRedirect::r301($category->getItemSlug());        
    }

    public function index($controller)
    {        
        if ($controller instanceof VSArticlePublicController) {
            switch (VSRequest::vs(0)) {
                case 'catalogue':
                    $this->__initCatalogueIndex($controller);
                    break;                
            }
        }
    }

}
