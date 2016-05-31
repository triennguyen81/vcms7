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
        }
    }

    public function home($controller)
    {
        if ($controller instanceof VSFrontpagePublicController) {
            $cateFactory = $this->modelCategory->getModuleCategories('Factory');
            array_shift($cateFactory); // remove root cate

            $listFilesFactory     = $this->modelFile->getRepresentative('Category', array_keys($cateFactory));
            $special              = $this->modelProduct->getProductByLabel('Product', 4, VSSetting::s('home_product_limit', 4));
            $listFilesSpecials    = $this->modelFile->getRepresentative('Product', array_keys($special));
            $recentArticles       = $this->modelArticle->virtualFilters(array('news'))->getRecent(VSSetting::s('news_home_limit', 3));
            $newsCate             = $this->modelArticle->getByCategory(array(19), 3);
            $listFilesArticlenews = $this->modelFile->getRepresentative('Article', array_keys($recentArticles));
            $listFilesArticle     = $this->modelFile->getRepresentative('Article', array_keys($newsCate));

            $controller->view->render('Frontpage/home', array(
                'banners'              => $this->modelFile->getDataByListIds('Banner', 1),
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
            ));
        } else {
            $controller->error404();
        }
    }

    private __initProductDetail($controller)
    {
        $id = intval($this->request->vs(2));

        if ($user = $this->modelUser->getUserLogined()) {
            $listProductLike = $this->model->getByObject('User', $user->getId());

            if (array_key_exists(VSRequest::vs(2), $listProductLike)) {
                $controller->view->addGlobal('productIsLiked', 1);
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
