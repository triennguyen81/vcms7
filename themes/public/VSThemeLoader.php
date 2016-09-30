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
        $this->modelUser     = VSModel::getInstance()->load('User');
        $this->modelFile     = VSFile::getInstance();
        $this->cartModel     = VSModel::getInstance()->load('Cart');
    }

    public function globalLoad($controller)
    {
        if ($controller instanceof VSControllerPublic) {
            $moduleClass = get_class($controller);
            $moduleName  = VSModule::parse($moduleClass);
            // ddd($moduleName);

            $controller->view->addGlobal('moduleName', $moduleName);

            if ($user = $this->modelUser->getLoggedIn()) {
                $controller->view->addGlobal('userLogined', $user);
            }

            $cart            = $this->cartModel->get();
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
            $controller->view->addGlobal('TOTAL_VISITORS', VSLog::getInstance()->countTotalVisitors());
            $controller->view->addGlobal('VISITORS_ONLINE', VSLog::getInstance()->countVisitorsOnline());
            $controller->view->addGlobal('listLinks', $this->modelLabel->getModuleLabels('Link'));
        }

        if ($controller instanceof VSProductPublicController) {
            $this->__initProductGlobal($controller);
        }
    }

    private function __initProductGlobal($controller)
    {
        $listProductCategories = $this->modelCategory->getModuleCategories($controller, false);
        array_shift($listProductCategories); // remove cate root

        $controller->view->addGlobal('listProductCategories', $listProductCategories);
    }

    public function home($controller)
    {
        if ($controller instanceof VSFrontpagePublicController) {
            $homeSlider         = $this->modelBanner->publicGet('home_slideshow');
            $listRecentProducts = $this->modelProduct->getRecent();

            $controller->view->setTitle($controller->lang->t('home_title', 'VCMS 7.0'));
            $controller->view->setTitleTag($controller->lang->t('home_title_tag', 'VCMS 7.0'));
            $controller->view->setMetaDescription($controller->lang->t('home_meta_description', 'Viet Solution CMS'));
            $controller->view->setMetaKeyword($controller->lang->t('home_meta_keyword', 'viet solution, cms'));
            $controller->view->render('Frontpage/home', array(
                'banners'               => $this->modelFile->getDataByListIds('Banner', $homeSlider->getId()),
                'listRecentProducts'    => $listRecentProducts,
                'listRecentProductImgs' => $this->modelFile->getRepresentative('Product', array_keys($listRecentProducts)),
            ));
        } else {
            $controller->error404();
        }
    }

    private function __initProductIndex($controller)
    {

    }

    private function __initOrderIndex($controller)
    {

    }

    private function __initAboutIndex($controller)
    {
        if ($item = $this->modelArticle->getFirst(VSRequest::vs(0))) {
            VSRedirect::r301(VSRequest::vs(0) . '/detail/' . $item->getId());
        }

        VSRedirect::to('/');
    }

    public function index($controller)
    {
        if ($controller instanceof VSOrderPublicController) {
            $this->__initOrderIndex($controller);
        }

        if ($controller instanceof VSProductPublicController) {
            $this->__initProductIndex($controller);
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
        if ($user = $this->modelUser->getLoggedIn()) {
            $id              = intval(VSRequest::vs(2));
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
