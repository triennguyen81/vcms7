<<<<<<< HEAD
<?php

/**
 * Class VSProductPublicController
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSProductPublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;
    private $__labelKey = 'productproperties';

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

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load("Product");
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelLabel    = VSModel::getInstance()->load('Label');
        $this->modelFile     = VSFile::getInstance();

        $this->categoryModel->setDataSetting(VSSetting::s('product_category_data', 1));

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        $listProduct =  $this->model->getAll();
        $listFiles = $this->modelFile->getRepresentative('Product',array_keys($listProduct));
        // ddd($listFiles);
        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . "_public_nav"));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_public_nav"));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Sản phẩm'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'sản phẩm, san pham, shop online'));
        $this->view->make(array(
            'listFiles'  => $listFiles,
            'listProduct' => $listProduct,
        ));
    }

    public function category()
    {
        $id       = intval($this->request->vs(2));
        $category = $this->categoryModel->getItem($id);

        if (!$category->getId()) {
            VSRedirect::to(VSRequest::vs(0));
        }

        $catePath = $this->categoryModel->getPath($id);

        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag());
        $this->view->setMetaDescription($category->getDescription());
        $this->view->setMetaKeyword($category->getKeyword());
        $this->view->addGlobal('pageCategory', $category);

        if (count($catePath) > 1) {
            array_shift($catePath);
            array_pop($catePath);
        }

        foreach ($catePath as $c) {
            $this->view->addNav($c->getTitle(), $c->getPath());
        }

        if ($category->isLeaf()) {
            $products  = $this->model->getByCategory(array($id), VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
            $listFiles = VSFile::getInstance()->getRepresentative('Product', array_keys($products));
        } else {
            $listCateDescendantIds = $this->categoryModel->getDescendantIds($id);
            $products              = $this->model->getByCategory($listCateDescendantIds, VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
            $listFiles             = VSFile::getInstance()->getRepresentative('Product', array_keys($products));
        }

        $this->view->make(array(
            'list'      => $products,
            'cate'      => $category,
            'listFiles' => $listFiles,
            'paging'    => $this->model->getPagingElements(),
            
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            $data            = $this->model->getItem($id);
            $listCate        = $data->getCategories();
            $cate            = end($listCate);
            $catePath        = $this->categoryModel->getPath($cate->getId());
            $relatedProducts = $this->model->getByCategory(array($cate->getId()), 10, $id);
            $ids             = array_merge(array_keys($relatedProducts), array($id));
            $listFiles       = VSFile::getInstance()->getRepresentative('product', $ids);
            if (count($catePath) > 1) {
                array_shift($catePath);
            }

            foreach ($catePath as $c) {
                $this->view->addNav($c->getTitle(), $c->getPath());
            }

            $this->view->setMetaDescription($data->getMetaDescription());
            $this->view->setMetaKeyword($data->getMetaKeyword());
            $this->view->addGlobal('pageCategory', $cate);
            $this->view->make(array(
                'data'            => $data,
                'listFiles'       => $listFiles,
                'relatedProducts' => $relatedProducts,
                'listMadeIn'      => $listMadeIn,
            ));

        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function getRecent($categoryId = 0, $limit = 15)
    {

        if (empty($limit)) {

            $limit = VSSetting::s('product_recent_limit', 15);

        }

        $limit = intval($limit);

        $where = array(

            $this->_fieldPrefix . 'lang'   => $this->__lang->getLanguage()->getCode(),

            $this->_fieldPrefix . 'status' => 1,

        );

        // $categoryId = intval($categoryId);

        // if(!empty($categoryId)) {

        //     $where[$this->_fieldPrefix.'categories_id'] = $categoryId;

        // }

        $data = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit);

        $products = array();

        foreach ($data as $k => $v) {

            $item = clone $this->_entity->init($v);

            $products[$item->getId()] = $item;

        }

        $this->_items = array_merge($products, $this->_items);

        return $products;

    }

}
=======
<?php

/**
 * Class VSProductPublicController
 * @author Nam Nguyen (nam.nv@vietsol.net)
 */

class VSProductPublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;
    private $__labelKey = 'productproperties';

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

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load("Product");
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelLabel    = VSModel::getInstance()->load('Label');
        $this->modelFile     = VSFile::getInstance();

        $this->categoryModel->setDataSetting(VSSetting::s('product_category_data', 1));

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        $newests    = $this->model->getProductByLabel('Product', 6);
        $promotions = $this->model->getProductByLabel('Product', 5);
        $sales      = $this->model->getProductByLabel('Product', 7);
        $keys       = array_merge(array_keys($newests), array_keys($promotions), array_keys($sales));
        $listFiles  = $this->modelFile->getRepresentative('product', $keys);

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . "_public_nav"));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_public_nav"));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Sản phẩm'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'sản phẩm, san pham, shop online'));
        $this->view->make(array(
            'newests'    => $newests,
            'promotions' => $promotions,
            'sales'      => $sales,
            'listFiles'  => $listFiles,
        ));
    }

    public function category()
    {
        $id = intval($this->request->vs(2));

        try {
            $category = $this->categoryModel->getItem($id);
        } catch (VSException $e) {
            $controller->error404();
        }

        $catePath = $this->categoryModel->getPath($id);

        // $this->view->setTitleTag($category->getTitleTag() . $this->lang->t('global_title_tag_suffix', ' | Vina Rèm'));
        // $this->view->setMetaDescription($category->getDescription());
        // $this->view->setMetaKeyword($category->getKeyword());
        $this->view->addGlobal('pageCategory', $category);

        if (count($catePath) > 1) {
            array_shift($catePath);
            array_pop($catePath);
        }

        foreach ($catePath as $c) {
            $this->view->addNav($c->getTitle(), $c->getPath());
        }

        if ($category->isLeaf()) {
            $products  = $this->model->getByCategory(array($id), VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
            $listFiles = VSFile::getInstance()->getRepresentative('Product', array_keys($products));
        } else {
            $listCateDescendantIds = $this->categoryModel->getDescendantIds($id);
            $products              = $this->model->getByCategory($listCateDescendantIds, VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
            $listFiles             = VSFile::getInstance()->getRepresentative('Product', array_keys($products));
        }

        $this->view->make(array(
            'list'      => $products,
            'cate'      => $category,
            'listFiles' => $listFiles,
            'paging'    => $this->model->getPagingElements(),
        ));
    }

    public function detail()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        try {

            $listCate        = $data->getCategories();
            $cate            = end($listCate);
            $catePath        = $this->categoryModel->getPath($cate->getId());
            $relatedProducts = $this->model->getByCategory(array($cate->getId()), VSSetting::s('product_related_limit', 24), $id);
            $ids             = array_merge(array_keys($relatedProducts), array($id));
            $listFiles       = VSFile::getInstance()->getRepresentative('product', $ids);
            $listMadeIn      = $this->modelLabel->getLabelChildren(10); // Label xuat xu

            if (count($catePath) > 1) {
                array_shift($catePath);
            }

            foreach ($catePath as $c) {
                $this->view->addNav($c->getTitle(), $c->getPath());
            }

            $this->view->setTitleTag($data->getTitleTag() . $this->lang->t('global_title_tag_suffix', ' | Vina Rèm'));
            $this->view->setMetaDescription($data->getMetaDescription());
            $this->view->setMetaKeyword($data->getMetaKeyword() ? $data->getMetaKeyword() : $data->getTitle());
            $this->view->addGlobal('pageCategory', $cate);
            $this->view->make(array(
                'data'            => $data,
                'listFiles'       => $listFiles,
                'relatedProducts' => $relatedProducts,
                'listMadeIn'      => $listMadeIn,
            ));

        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function getRecent($categoryId = 0, $limit = 15)
    {

        if (empty($limit)) {

            $limit = VSSetting::s('product_recent_limit', 15);

        }

        $limit = intval($limit);

        $where = array(

            $this->_fieldPrefix . 'lang'   => $this->__lang->getLanguage()->getCode(),

            $this->_fieldPrefix . 'status' => 1,

        );

        // $categoryId = intval($categoryId);

        // if(!empty($categoryId)) {

        //     $where[$this->_fieldPrefix.'categories_id'] = $categoryId;

        // }

        $data = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit);

        $products = array();

        foreach ($data as $k => $v) {

            $item = clone $this->_entity->init($v);

            $products[$item->getId()] = $item;

        }

        $this->_items = array_merge($products, $this->_items);

        return $products;

    }

}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
