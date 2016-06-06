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
        $this->modelUser     = VSModel::getInstance()->load('User');
        $this->modelFile     = VSFile::getInstance();
    }

    public function globalLoad($controller)
    {
        if ($controller instanceof VSControllerPublic) {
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
            $controller->view->addGlobal('minBirthYear', intval(date('Y')) - 100);
            $controller->view->addGlobal('maxBirthYear', intval(date('Y')) - 1);

            if ($user = $this->modelUser->getUserLogined()) {
                $controller->view->addGlobal('userLogined', $user);
            }

            $cart            = VSCart::get();
            $listProduct     = $this->modelProduct->getByIds(array_keys($cart));
            $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
            $cartTotalPrice  = 0;

            foreach ($cart as $productId => $productAmount) {
                $cartTotalPrice += ($listProduct[$productId]->getPrice() * $productAmount);
            }

            $controller->view->addGlobal('CART', $cart);
            $controller->view->addGlobal('CART_TOTAL_PRICE', $cartTotalPrice);
            $controller->view->addGlobal('CART_LIST_PRODUCT', $listProduct);
            $controller->view->addGlobal('CART_PRODUCTS_IMGS', $listProductImgs);
        }
    }

    public function home($controller)
    {
        if ($controller instanceof VSFrontpagePublicController) {
            $cateFactory = $this->modelCategory->getModuleCategories('System');

            unset($cateFactory[key($cateFactory)]); // remove root cate

            $listFilesFactory     = $this->modelFile->getRepresentative('category', array_keys($cateFactory));
            $special              = $this->modelProduct->getProductByLabel('Product', 4, VSSetting::s('home_product_limit', 4));
            $listFilesSpecials    = $this->modelFile->getRepresentative('Product', array_keys($special));
            $recentArticles       = $this->modelArticle->virtualFilters(array('news'))->getRecent(VSSetting::s('news_home_limit', 3));
            $newsCate             = $this->modelArticle->getByCategory(array(19), 3);
            $listFilesArticlenews = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
            $listFilesArticle     = $this->modelFile->getRepresentative('Article', array_keys($newsCate));
            $avatarAbout          = $this->modelFile->getRepresentative('Banner', array(2));
            $avatarOutlets        = $this->modelFile->getRepresentative('Banner', array(3));
            $avatarOutletsCheck   = $this->modelFile->getRepresentative('Banner', array(4));

            $controller->view->setTitle($controller->lang->t('home_title', 'Trung tâm sâm Hoàng Gia'));
            $controller->view->setTitleTag($controller->lang->t('home_title_tag', 'Trung tâm sâm Hoàng Gia Việt Nam'));
            $controller->view->setMetaDescription($controller->lang->t('home_meta_description', 'Website của trung tâm Sâm Hoàng Gia Việt Nam'));
            $controller->view->setMetaKeyword($controller->lang->t('home_meta_keyword', 'sâm việt nam, sam viet nam, nấm việt nam'));
            $controller->view->render('Frontpage/home', array(
                'banners'              => $this->modelFile->getDataByListIds('Banner', 1),
                'avatarAbout'          => reset($avatarAbout),
                'avatarOutlets'        => reset($avatarOutlets),
                'avatarOutletsCheck'   => reset($avatarOutletsCheck),
                'cateFactory'          => $cateFactory,
                'specials'             => $special,
                'listFilesSpecials'    => $listFilesSpecials,
                'listFilesFactory'     => $listFilesFactory,
                'newsCate'             => $newsCate,
                'listFilesArticle'     => $listFilesArticle,
                'recentArticles'       => $recentArticles,
                'listFilesArticlenews' => $listFilesArticlenews,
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

    private function __initProductDetail($controller)
    {
        $id = intval(VSRequest::vs(2));

        if ($user = $this->modelUser->getUserLogined()) {
            $listProductLike = $this->modelProduct->getByObject('User', $user->getId());

            if (!array_key_exists($id, $listProductLike)) {
                $controller->view->addGlobal('productNotLike', 1);
            }
        }
    }

    public function detail($controller)
    {
        if ($controller instanceof VSProductPublicController) {
            $this->__initProductDetail($controller);
        }
    }
}
