<<<<<<< HEAD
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
        $this->modelFile     = VSFile::getInstance();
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

        $cateProducts      = $this->modelCategory->getModuleCategories('Product');
        $special           = $this->modelProduct->getProductByLabel('Product', 8, VSSetting::s('home_product_limit', 10));
        $listFiles         = $this->modelFile->getRepresentative('Category', array_keys($cateProducts));
        $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));
        $banners           = $this->modelFile->getDataByListIds('Banner', 1);
        $partners          = $this->modelFile->getDataByListIds('Banner', 2);

        array_shift($cateProducts); // remove root cate

        $controller->view->render('Frontpage/home', array(
            'banners'           => $banners,
            'partners'          => $partners,
            'cateProducts'      => $cateProducts,
            'specials'          => $special,
            'listFiles'         => $listFiles,
            'listFilesSpecials' => $listFilesSpecials,
        ));
    }
}
=======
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
        $this->modelFile     = VSFile::getInstance();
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

        $cateProducts      = $this->modelCategory->getModuleCategories('Product');
        $special           = $this->modelProduct->getProductByLabel('Product', 8, VSSetting::s('home_product_limit', 10));
        $listFiles         = $this->modelFile->getRepresentative('Category', array_keys($cateProducts));
        $listFilesSpecials = $this->modelFile->getRepresentative('Product', array_keys($special));
        $banners           = $this->modelFile->getDataByListIds('Banner', 1);
        $partners          = $this->modelFile->getDataByListIds('Banner', 2);

        array_shift($cateProducts); // remove root cate

        $controller->view->render('Frontpage/home', array(
            'banners'           => $banners,
            'partners'          => $partners,
            'cateProducts'      => $cateProducts,
            'specials'          => $special,
            'listFiles'         => $listFiles,
            'listFilesSpecials' => $listFilesSpecials,
        ));
    }

    public function category($controller)
    {
        if (!$controller instanceof VSProductPublicController) {
            return;
        }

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
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
