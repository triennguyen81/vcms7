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

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelBackend  = VSModel::getInstance()->load($this, '', '', false);
        $this->categoryModel = VSModel::getInstance()->load('Category');
        $this->modelLabel    = VSModel::getInstance()->load('Label');
        $this->modelFile     = VSFile::getInstance();

        $this->categoryModel->setDataSetting(VSSetting::s('product_category_data', 1));

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);

        if (VSModule::checkInstall('Attribute')) {
            $this->attributeModel        = VSModel::getInstance()->load('Attribute');
            $this->attributeGroupModel   = VSModel::getInstance()->load($this->attributeModel, 'AttributeGroup');
            $this->attributeGroupDefault = $this->attributeGroupModel->getDefault();
            $this->attributeTypes        = $this->attributeModel->getListTypes();
            $this->attributes            = $this->attributeModel->getByGroupId($this->attributeGroupDefault->getId(), false);

            $this->view->addGlobal('listAttributeTypes', $this->attributeTypes);
            $this->view->addGlobal('productAttributes', $this->attributes);
        }
    }

    public function index()
    {
        $listProduct     = $this->model->getAll();
        $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));
        $titleTagSuffix  = VSRequest::get('page') ? ' - ' . $this->lang->t('global_page', 'trang') . VSRequest::get('page') : '';

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . "_page_title", 'Sản phẩm'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_page_title_tag", 'Sản phẩm') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_meta_description', 'Sản phẩm'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_meta_keyword', 'sản phẩm, san pham, shop online'));
        $this->view->make(array(
            'listProducts'    => $listProduct,
            'listProductImgs' => $listProductImgs,
            'paging'          => $this->model->getPagingElements(),
        ));
    }

    public function category()
    {
        $id = intval($this->request->vs(2));

        try {
            $category = $this->categoryModel->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        if (VSModule::checkInstall('Attribute')) {
            if ($groupSelected = $this->attributeGroupModel->getByObject($this->categoryModel, $category->getId())) {
                $this->view->addGlobal('productAttributes', $this->attributeModel->getByGroupId($groupSelected->getId(), false));
            }
        }

        $catePath = $this->categoryModel->getPath($id);

        // $this->view->setTitleTag($category->getTitleTag() . $this->lang->t('global_title_tag_suffix', ' | Vina Rèm'));
        // $this->view->setMetaDescription($category->getDescription());
        // $this->view->setMetaKeyword($category->getKeyword());

        if (count($catePath) > 1) {
            array_shift($catePath);
            array_pop($catePath);
        }

        foreach ($catePath as $c) {
            $this->view->addNav($c->getTitle(), $c->getPath());
        }

        if ($category->isLeaf()) {
            $listProducts    = $this->model->getByCategory(array($id), VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
            $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProducts));
        } else {
            $listCateDescendantIds = $this->categoryModel->getDescendantIds($id);
            $listProducts          = $this->model->getByCategory($listCateDescendantIds, VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
            $listProductImgs       = VSFile::getInstance()->getRepresentative('Product', array_keys($listProducts));
        }

        $this->view->make(array(
            'listProducts'    => $listProducts,
            'productCategory' => $category,
            'listProductImgs' => $listProductImgs,
            'paging'          => $this->model->getPagingElements(),
        ));
    }

    public function detail()
    {
        $id = intval($this->request->vs(2));

        try {
            $product = $this->model->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        if (VSModule::checkInstall('Attribute')) {
            $attributeItemModel      = VSModel::getInstance()->load($this->attributeModel, 'AttributeItem');
            $productAttributeItemIds = $attributeItemModel->getIdsByObject($this, $product->getId());
            $groupSelected           = $this->attributeGroupModel->getByObject($this, $product->getId());

            $this->view->addGlobal('productDetailAttributes', $this->attributeModel->getByGroupId($groupSelected->getId(), false));
            $this->view->addGlobal('productAttributeValues', $this->attributeModel->getValuesByObject($this, $product->getId()));
            $this->view->addGlobal('productAttributeItems', $attributeItemModel->getByIds($productAttributeItemIds));
            $this->view->addGlobal('productAttributeItemValues', $attributeItemModel->getValuesByObject($this, $product->getId()));
        }

        try {
            $listCate        = $this->categoryModel->getItemCategories($this, $id);
            $cate            = end($listCate);
            $catePath        = $this->categoryModel->getPath($cate->getId());
            $relatedProducts = $this->model->getByCategory(array($cate->getId()), VSSetting::s('product_related_limit', 24), $id);
            $modelFile       = VSFile::getInstance();
            $listFiles       = $modelFile->getRepresentative('Product', array_merge(array_keys($relatedProducts), array($id)));

            if (count($catePath) > 1) {
                array_shift($catePath);
            }

            foreach ($catePath as $c) {
                $this->view->addNav($c->getTitle(), $c->getPath());
            }

            $this->view->setTitle($product->getTitle());
            $this->view->setTitleTag($product->getTitleTag() ? $product->getTitleTag() : $product->getTitle());
            $this->view->setMetaDescription($product->getMetaDescription());
            $this->view->setMetaKeyword($product->getMetaKeyword() ? $product->getMetaKeyword() : $product->getTitle());
            $this->view->addGlobal('pageCategory', $cate);
            $this->view->make(array(
                'product'         => $product,
                'listProductImgs' => $listFiles,
                'productImgs'     => $modelFile->getDataByListIds('Product', $id),
                'relatedProducts' => $relatedProducts,
            ));

        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function view()
    {
        $id = intval($this->request->vs(2));

        try {
            $product = $this->model->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        $this->view->make(array(
            'product'     => $product,
            'productImgs' => VSFile::getInstance()->getDataByListIds('Product', $id),
        ));
    }

    public function addObject()
    {
        $moduleName = VSModule::parse(VSRequest::vs(2));
        $itemId     = VSRequest::vs(3);
        $productId  = intval(VSRequest::vs(4));

        $listProductsObjects = $this->model->getByObject($moduleName, $itemId);

        if (!array_key_exists($productId, $listProductsObjects)) {
            if ($this->modelBackend->addObjects($moduleName, $itemId, array($productId))) {
                $this->setMessage($this->lang->t('product_add_object_' . strtolower($moduleName), 'Đã thêm sản phẩm vào danh sách yêu thích.'));
            }
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function search()
    {
        $kw = VSRequest::get('kw');

        try {
            $listProduct     = $this->model->searchTitle($kw);
            $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_search_page_title_tag", 'Tìm sản phẩm'));
        $this->view->addGlobal('productSearchKeyword', $kw);
        $this->view->addNav($this->lang->t('product_search_page_title_tag', 'Tìm sản phẩm'));
        $this->view->addNav($kw);
        $this->view->render('Product/search', array(
            'listProduct'     => $listProduct,
            'listProductImgs' => $listProductImgs,
        ));
    }

    public function postSearch()
    {
        $kw = $this->request->post('kw');

        try {
            $listProduct     = $this->model->searchTitle($kw);
            $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_search_page_title_tag", 'Tìm sản phẩm'));
        $this->view->addGlobal('productSearchKeyword', $kw);
        $this->view->addNav($this->lang->t('product_search_page_title_tag', 'Tìm sản phẩm'));
        $this->view->addNav($kw);
        $this->view->render('Product/search', array(
            'listProduct'     => $listProduct,
            'listProductImgs' => $listProductImgs,
        ));
    }

    public function postFilter()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $values = array();
        $items  = array();

        foreach ($this->attributes as $attr) {
            $attrPost = VSRequest::post('attribute_' . $attr->getId());
            if (!empty($attrPost) && !is_array($attrPost)) {
                $values[] = $attrPost;
            }

            if (!empty($attrPost) && is_array($attrPost)) {
                $items = array_merge($items, $attrPost);
            }
        }

        VSSession::set('product_filter_attribute_values', $values);
        VSSession::set('product_filter_attribute_items', $items);

        VSRedirect::to('product/filtering');
    }

    public function filtering()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $values = VSSession::get('product_filter_attribute_values');
        $items  = VSSession::get('product_filter_attribute_items');

        $attributeItemModel = VSModel::getInstance()->load($this->attributeModel, 'AttributeItem');
        $productIdsValues   = $this->attributeModel->getObjectIdByValues($this, $values);
        $productIdsItems    = $attributeItemModel->getObjectIdByIds($this, $items);
        $productIds         = $productIdsValues;

        foreach ($productIdsItems as $v) {
            if (!in_array($v, $productIdsValues)) {
                $productIds[] = $v;
            }
        }

        $listProduct     = $this->model->getByIds($productIds);
        $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));

        $this->view->addGlobal('filterValues', $values);
        $this->view->addGlobal('filterItems', $items);
        $this->view->setTitleTag($this->lang->t('product_filter_title_tag', 'Lọc sản phẩm'));
        $this->view->addNav($this->lang->t('product_filter_title_tag'));
        $this->view->render('Product/filter', array(
            'listProduct'      => $listProduct,
            'listProductImgs'  => $listProductImgs,
            'successFilterMsg' => sprintf($this->lang->t('product_filter_success_msg', 'Có %s sản phẩm phù hợp với điều kiện lọc.'), count($listProduct)),
        ));
    }
}
