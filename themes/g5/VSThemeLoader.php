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
        $this->modelCateObj  = VSModel::getInstance()->load('VSCategoryModel', 'CategoryObject');
        $this->modelBanner   = VSModel::getInstance()->load('Banner');
        $this->modelFile     = VSFile::getInstance();
    }

    public function globalLoad($controller)
    {
        if ($controller instanceof VSControllerPublic) {
            $moduleClass = get_class($controller);
            $moduleName  = VSModule::parse($moduleClass);
            // ddd($moduleName);
            $categoryIds     = array();
            $productCateRoot = $this->modelCategory->getModuleRootCategory('Product');
            $cateProductMenu = $this->modelCategory->getModuleCategories('Product');
            $cateProducts    = $this->modelCategory->getCategoryChildren($productCateRoot->getId());
            array_shift($cateProductMenu); // remove cate root

            $listImageCP = $this->modelFile->getRepresentative('category', array_keys($cateProducts));

            $controller->view->addGlobal('cateProductMenu', $cateProducts);
            $controller->view->addGlobal('cateProducts', $cateProducts);
            $controller->view->addGlobal('listImageCP', $listImageCP);
            $controller->view->addGlobal('moduleName', $moduleName);
        }

        if ($controller instanceof VSProductPublicController) {
            $listBrand  = $this->modelLabel->getLabelChildren(12);
            $listFilter = $this->modelLabel->getLabelChildren(16);

            foreach ($listBrand as $b) {
                $b->totalProduct = $this->modelProduct->countByLabel($b->getId());
            }

            foreach ($listFilter as $f) {
                $f->totalProduct = $this->modelProduct->countByLabel($f->getId());
            }

            $controller->view->addGlobal('listBrand', $listBrand);
            $controller->view->addGlobal('listFilter', $listFilter);
        }
    }

    public function home($controller)
    {
        if ($controller instanceof VSFrontpagePublicController) {
            $productCateRoot = $this->modelCategory->getModuleRootCategory('Product');
            $cateProducts    = $this->modelCategory->getCategoryChildren($productCateRoot->getId());

            foreach ($cateProducts as $key => $value) {
                $value->listChildren = $this->modelCategory->getCategoryChildren($value->getId());
                $value->listPro      = $this->modelProduct->getByCategory(array($key), 8);
                $value->listFiles    = $this->modelFile->getRepresentative('Product', array_keys($value->listPro));
            }

            // $listProducts       = $this->modelProduct->getAll();
            // $cateobj=$this->modelCateObj->getAllByCateObj('Product');

            $special = $this->modelProduct->getProductByLabel('Product', 18, VSSetting::s('home_product_limit', 8));

            $newProduct          = $this->modelProduct->getRecent('Product', VSSetting::s('home_product_limit', 8));
            $listFilesNewProduct = $this->modelFile->getRepresentative('Product', array_keys($newProduct));

            $listImageCP       = $this->modelFile->getRepresentative('Category', array_keys($cateProducts));
            $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));
            $homeSlideshow     = $this->modelBanner->publicGet('home_slideshow');
            $banners           = $this->modelFile->getDataByListIds('Banner', $homeSlideshow->getId());

            $recentArticles = $this->modelArticle->virtualFilters(array('news'))
                ->getRecent(VSSetting::s('news_home_limit', 1));

            $recentArticlesNews = $this->modelArticle->virtualFilters(array('news'))
                ->getRecent(VSSetting::s('home_news_limit', 10));

            $newsCate         = $this->modelArticle->getByCategory(array(13), 1);
            $listFilesArticle = $this->modelFile->getRepresentative('Article', array_keys($newsCate));

            $newsCateSidebar         = $this->modelArticle->getByCategory(array(13), 10);
            $listFilesArticleSidebar = $this->modelFile->getRepresentative('Article', array_keys($newsCateSidebar));

            $listFilesArticlenews        = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
            $listFilesArticlenewssidebar = $this->modelFile->getRepresentative('Article', array_keys($recentArticlesNews));

            $controller->view->render('Frontpage/home', array(
                'cateProducts'                => $cateProducts,
                'banners'                     => $banners,
                'specials'                    => $special,
                'listImageCP'                 => $listImageCP,
                'listFilesSpecials'           => $listFilesSpecials,
                'newProduct'                  => $newProduct,
                'listFilesNewProduct'         => $listFilesNewProduct,
                'listFilesArticle'            => $listFilesArticle,
                'recentArticles'              => $recentArticles,
                'newsCate'                    => $newsCate,
                'recentArticlesNews'          => $recentArticlesNews,
                'listFilesArticlenews'        => $listFilesArticlenews,
                'listFilesArticlenewssidebar' => $listFilesArticlenewssidebar,
                'newsCateSidebar'             => $newsCateSidebar,
                'listFilesArticleSidebar'     => $listFilesArticleSidebar,
            ));
        }
    }

    private function __initProductDetail($controller)
    {
        $supportonlineModel = VSModel::getInstance()->load('Supportonline');
        $controller->view->addGlobal('listSupportonline', $supportonlineModel->getAll());
    }

    private function __initProductCategory($controller)
    {
        $id = intval(VSRequest::vs(2));

        try {
            $category = $this->modelCategory->getItem($id);
        } catch (VSException $e) {
            $controller->error404();
        }

        if ($category->isLeaf()) {
            $cateProductChildren = $this->modelCategory->getCategoryChildren($category->getParentId());
            unset($cateProductChildren[$id]);
        } else {
            $cateProductChildren = $this->modelCategory->getCategoryChildren($id);
        }

        foreach ($cateProductChildren as $c) {
            $c->totalProduct = $this->modelProduct->countByCategory($c->getId());
        }

        $controller->view->addGlobal('cateProductChildren', $cateProductChildren);
        $controller->view->setTitle($category->getTitle());
        $controller->view->setTitleTag($category->getTitleTag() ? $category->getTitleTag() : $category->getTitle());
        $controller->view->setMetaDescription($category->getDescription() ? $category->getDescription() : $category->getTitle());
        $controller->view->setMetaKeyword($category->getKeyword() ? $category->getKeyword() : $category->getTitle());
    }

    private function __initProductIndex($controller)
    {
        $productCateRoot = $this->modelCategory->getModuleRootCategory('Product');
        $cateProducts    = $this->modelCategory->getCategoryChildren($productCateRoot->getId());

        foreach ($cateProducts as $c) {
            $c->totalProduct = $this->modelProduct->countByCategory($c->getId());
        }

        $controller->view->addGlobal('cateProductChildren', $cateProducts);
    }

    public function index($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductIndex($controller);
        }
    }

    public function category($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductCategory($controller);
        }
    }

    public function detail($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductDetail($controller);
        }
    }
}
