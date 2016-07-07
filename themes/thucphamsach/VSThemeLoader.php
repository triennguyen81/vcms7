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
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        // $this->modelUser     = VSModel::getInstance()->load('User');
        $this->modelFile = VSFile::getInstance();
    }

    public function globalLoad($controller)
    {
        if ($controller instanceof VSControllerPublic) {
            $moduleClass = get_class($controller);
            $moduleName  = VSModule::parse($moduleClass);
            // ddd($moduleName);

            $controller->view->addGlobal('moduleName', $moduleName);
            $controller->view->addGlobal('minBirthYear', intval(date('Y')) - 100);
            $controller->view->addGlobal('maxBirthYear', intval(date('Y')) - 1);

            // if ($user = $this->modelUser->getUserLogined()) {
            //     $controller->view->addGlobal('userLogined', $user);
            // }
            $proHighlight = $this->modelProduct->getProductByLabel('Product', 4, VSSetting::s('home_product_limit', 10));

            $listFilesProHigh = VSFile::getInstance()->getRepresentative('Product', array_keys($proHighlight));

            $listBanners = $this->modelBanner->getAll();

            foreach ($listBanners as $value) {
                if ($value->getTitle() == VSRequest::vs(0)) {
                    $listBanner = $this->modelFile->getDataByListIds('Banner', $value->getId());
                    break;
                }
            }
            $articleHelp = $this->modelArticle->virtualFilters(array('help'))->getRecent(VSSetting::s('news_home_limit', 4));

            $articleInfo = $this->modelArticle->virtualFilters(array('info'))->getRecent(VSSetting::s('news_home_limit', 4));

            $cart            = VSCart::get();
            $listProduct     = $this->modelProduct->getByIds(array_keys($cart));
            $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
            $cartTotalPrice  = 0;

            foreach ($cart as $productId => $productAmount) {
                $cartTotalPrice += ($listProduct[$productId]->getPrice() * $productAmount);
            }
            $getChildCat = $this->modelCategory->getModuleCategories('product');
            array_shift($getChildCat);
            // ddd($getChildCat);

            $controller->view->addGlobal('CART', $cart);
            $controller->view->addGlobal('CART_TOTAL_PRICE', $cartTotalPrice);
            $controller->view->addGlobal('CART_LIST_PRODUCT', $listProduct);
            $controller->view->addGlobal('CART_PRODUCTS_IMGS', $listProductImgs);
            $controller->view->addGlobal('TOTAL_VISITORS', VSLog::getInstance()->countTotalVisitors());
            $controller->view->addGlobal('VISITORS_ONLINE', VSLog::getInstance()->countVisitorsOnline());
            $controller->view->addGlobal('childCatProduct', $getChildCat);
            $controller->view->addGlobal('banner_page', $listBanner);
            $controller->view->addGlobal('articleHelp', $articleHelp);
            $controller->view->addGlobal('articleInfo', $articleInfo);

            $controller->view->addGlobal('highlight', $proHighlight);
            $controller->view->addGlobal('listFilesProHigh', $listFilesProHigh);
        }
    }

    public function home($controller)
    {
        if ($controller instanceof VSFrontpagePublicController) {

            $special           = $this->modelProduct->getProductByLabel('Product', 4, VSSetting::s('home_product_limit', 10));
            $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));

            $productNews          = $this->modelProduct->getProductByLabel('Product', 5, VSSetting::s('home_product_limit', 10));
            $listFilesProductNews = $this->modelFile->getRepresentative('Product', array_keys($productNews));

            $recentArticles = $this->modelArticle->virtualFilters(array('news'))->getRecent(VSSetting::s('news_home_limit', 10));
            // ddd($recentArticles);
            $newsCate = $this->modelArticle->getByCategory(array(19), 3);

            $listFilesArticlenews = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
            $listFilesArticle     = $this->modelFile->getRepresentative('Article', array_keys($newsCate));

            $listCateProduct      = $this->modelCategory->getCategoryChildren(5);
            $listFilesCateProduct = $this->modelFile->getRepresentative('category', array_keys($listCateProduct));

            $bannerHome = $this->modelFile->getDataByListIds('Banner', 7);
            // ddd($bannerHome);

            $arrId = array();

            foreach ($listCateProduct as $value) {
                $idCate         = $value->getId();
                $listCatePro    = $this->modelProduct->getByCategory(array($idCate));
                $arrId[$idCate] = $listCatePro;
            }
            $getAllProduct = $this->modelProduct->getAll();
            // ddd($getAllProduct);
            $listFile = $this->modelFile->getRepresentative('product', array_keys($getAllProduct));

            $controller->view->render('Frontpage/home', array(
                'banners'              => $this->modelFile->getDataByListIds('Banner', 1),
                'bannerHome'           => $this->modelFile->getDataByListIds('Banner', 7),
                'cateFactory'          => $cateFactory,
                'specials'             => $special,
                'listFilesSpecials'    => $listFilesSpecials,
                'productNews'          => $productNews,
                'listFilesProductNews' => $listFilesProductNews,
                'listFilesFactory'     => $listFilesFactory,
                'newsCate'             => $newsCate,
                'listFilesArticle'     => $listFilesArticle,
                'recentArticles'       => $recentArticles,
                'listFilesArticlenews' => $listFilesArticlenews,
                'cateProduct'          => $listCateProduct,
                'filesCateProduct'     => $listFilesCateProduct,
                'listFilesCatePro'     => $arrId,
                'listCatePro'          => $listCatePro,
                'listFile'             => $listFile,
            ));
        } else {
            $controller->error404();
        }
    }

    private function __initOrderIndex($controller)
    {
        $listCheckoutType = $this->modelArticle->getByVirtual(array('CheckoutType'));

        $controller->view->addGlobal('listCheckoutType', $listCheckoutType);
    }

    private function __initAboutIndex($controller)
    {
        $item = $this->modelArticle->getFirst(VSRequest::vs(0));
        VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
    }

    public function index($controller)
    {
        if ($controller instanceof VSOrderPublicController) {
            $this->__initOrderIndex($controller);
        }

        if ($controller instanceof VSArticlePublicController && VSRequest::vs(0) == 'about') {
            $this->__initAboutIndex($controller);
        }
    }

    public function postIndex($controller)
    {
        if ($controller instanceof VSOrderPublicController) {
            $this->__initOrderIndex($controller);
        }
    }

    // private function __initProductDetail($controller)
    // {
    //     if ($user = $this->modelUser->getUserLogined()) {
    //         $id              = intval(VSRequest::vs(2));
    //         $listProductLike = $this->modelProduct->getByObject('User', $user->getId());

    //         if (!array_key_exists($id, $listProductLike)) {
    //             $controller->view->addGlobal('productNotLike', 1);
    //         }
    //     }
    // }

    // public function detail($controller)
    // {
    //     if ($controller instanceof VSProductPublicController) {
    //         $this->__initProductDetail($controller);
    //     }
    // }
}
