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

            $controller->view->addGlobal('CART', VSCart::get());
            $controller->view->addGlobal('cateProductMenu', $cateProductMenu);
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

        if ($controller instanceof VSArticlePublicController) {
            switch (VSRequest::vs(0)) {
                case 'about':
                    $this->__initAboutGlobal($controller);
                    break;
                case 'policy':
                    $this->__initAboutGlobal($controller);
                    break;
                case 'news':
                    $this->__initNewsGlobal($controller);
                    break;
                case 'promotion':
                    $this->__initPromotionGlobal($controller);
                    break;
                default:
                    $this->__initArticleGlobal($controller);
            }
        }
    }

    private function __initArticleGlobal($controller)
    {

    }

    private function __initAboutGlobal($controller)
    {

    }

    private function __initNewsGlobal($controller)
    {
        $listNewsSidebar = $this->modelArticle->getByVirtual(array('News'), VSSetting::s('news_sidebar_limit', 10));
        $controller->view->addGlobal('listNewsSidebar', $listNewsSidebar);
        $controller->view->addGlobal('listNewsSidebarImgs', $this->modelFile->getRepresentative('article', array_keys($listNewsSidebar)));
    }

    private function __initPromotionGlobal($controller)
    {
        $listNewsSidebar = $this->modelArticle->getByVirtual(array('Promotion'), VSSetting::s('news_sidebar_limit', 10));
        $controller->view->addGlobal('listNewsSidebar', $listNewsSidebar);
        $controller->view->addGlobal('listNewsSidebarImgs', $this->modelFile->getRepresentative('article', array_keys($listNewsSidebar)));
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

            $listNews          = $this->modelArticle->getByVirtual(array('News'), VSSetting::s('home_news_limit', 10));
            $listPromotion     = $this->modelArticle->getByVirtual(array('Promotion'), VSSetting::s('home_promotion_news_limit', 10));
            $listNewsImgs      = $this->modelFile->getRepresentative('Article', array_keys($listNews));
            $listPromotionImgs = $this->modelFile->getRepresentative('Article', array_keys($listPromotion));

            $controller->view->render('Frontpage/home', array(
                'cateProducts'        => $cateProducts,
                'banners'             => $banners,
                'specials'            => $special,
                'listImageCP'         => $listImageCP,
                'listFilesSpecials'   => $listFilesSpecials,
                'newProduct'          => $newProduct,
                'listFilesNewProduct' => $listFilesNewProduct,
                'listNews'            => $listNews,
                'listPromotion'       => $listPromotion,
                'listNewsImgs'        => $listNewsImgs,
                'listPromotionImgs'   => $listPromotionImgs,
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

    private function __initArticleIndex($controller)
    {

    }

    private function __initNewsIndex($controller)
    {

    }

    private function __initPromotionIndex($controller)
    {

    }

    private function __initAboutIndex($controller)
    {
        $item       = $this->modelArticle->getFirst(VSRequest::vs(0));
        $categories = $this->modelCategory->getModuleCategories(VSRequest::vs(0));

        if ($item !== false && count($categories) == 1) {
            VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
        }
    }

    public function index($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductIndex($controller);
        }

        if ($controller instanceof VSArticlePublicController) {
            switch (VSRequest::vs(0)) {
                case 'about':
                    $this->__initAboutIndex($controller);
                    break;
                case 'policy':
                    $this->__initAboutIndex($controller);
                    break;
                case 'news':
                    $this->__initNewsIndex($controller);
                    break;
                case 'promotion':
                    $this->__initPromotionIndex($controller);
                    break;
                default:
                    $this->__initArticleIndex($controller);
            }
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
