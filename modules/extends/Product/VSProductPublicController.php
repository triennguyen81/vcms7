<?php
/**
 * Class VSProductPublicController
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . "Type" . DS . "VSLoader" . PHP_EXT;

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
            $this->attributeItemModel    = VSModel::getInstance()->load($this->attributeModel, 'AttributeItem');
            $this->attributeGroupModel   = VSModel::getInstance()->load($this->attributeModel, 'AttributeGroup');
            $this->attributeGroupDefault = $this->attributeGroupModel->getDefault();
            $this->attributeTypes        = $this->attributeModel->getListTypes();
            $this->attributes            = $this->attributeModel->getByGroupId($this->attributeGroupDefault->getId(), false);

            $this->view->addGlobal('listAttributeTypes', $this->attributeTypes);
            $this->view->addGlobal('productAttributes', $this->attributes);
        }

        // $listProductsViewed = $this->model->getListViewed();
        // $this->view->addGlobal('listProductsViewed', $listProductsViewed);
        // $this->view->addGlobal('productsViewedImgs', $this->modelFile->getRepresentative('Product', array_keys($listProductsViewed)));
    }

    public function bundle()
    {
        $id = $this->request->vs(2);

        try {
            $product = $this->model->getItem($id);
            // Get list of product ids to get thumbnail
            $productIds = array($product->getId());
            foreach ($product->getBundleOptions() as $option) {
                foreach ($option->getItems() as $item) {
                    $productIds[] = $item->getProduct()->getId();
                }
            }

            $productFiles = $this->modelFile->getRepresentative('Product', $productIds);
        } catch (VSException $e) {

        }

        $this->view->make(array(
            'product'      => $product,
            'productFiles' => $productFiles,
        ));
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

        $this->model->setViewed($product->getId());

        if (VSModule::checkInstall('Attribute')) {
            $this->attributeModel->loadForObjects(array($product->getId() => $product));
            // $productAttributeItemIds = $this->attributeItemModel->getIdsByObject($this, $product->getId());
            // $groupSelected           = $this->attributeGroupModel->getByObject($this, $product->getId());
            //
            // $this->view->addGlobal('productDetailAttributes', $this->attributeModel->getByGroupId($groupSelected->getId(), false));
            // $this->view->addGlobal('productAttributeValues', $this->attributeModel->getValuesByObject($this, $product->getId()));
            // $this->view->addGlobal('productAttributeItems', $this->attributeItemModel->getByIds($productAttributeItemIds));
            // $this->view->addGlobal('productAttributeItemValues', $this->attributeItemModel->getValuesByObject($this, $product->getId()));
        }

        if (VSModule::checkInstall('Comment')) {
            $commentModel = VSModel::getInstance()->load('Comment');

            $this->view->addGlobal('productComments', $commentModel->getByObject($this, $product->getId()));
        }

        $listProductsLink = array();
        if (VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
            $listProductsLink = $this->model->getProductsLink($product->getId());
            $this->view->addGlobal('listProductsLink', $listProductsLink);
        }

        try {
            $modelFile = VSFile::getInstance();
            $listCate  = $this->categoryModel->getItemCategories($this, $id);
            $cate      = end($listCate);

            if ($cate) {
                $catePath        = $this->categoryModel->getPath($cate->getId());
                $relatedProducts = $this->model->getByCategory(array($cate->getId()), VSSetting::s('product_related_limit', 24), $id);

                if (count($catePath) > 1) {
                    array_shift($catePath);
                }

                foreach ($catePath as $c) {
                    $this->view->addNav($c->getTitle(), $c->getPath());
                }
            } else {
                $relatedProducts = $this->model->virtualFilters(array(VSRequest::vs(0)))->getRecent(VSSetting::s('product_related_limit', 24), $id);
            }

            $listFiles = $modelFile->getRepresentative('Product', array_merge(array_keys($relatedProducts), array($id), array_keys($listProductsLink)));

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
        $this->searching(VSRequest::get('kw'));
    }

    public function postSearch()
    {
        $this->searching(VSRequest::post('kw'));
    }

    public function searching($title)
    {
        $virtual = true;

        if (VSRequest::vs(0) == 'product') {
            $virtual = false;
        }

        try {
            $listProduct     = $this->model->searchTitle($title, $virtual);
            $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . "_search_page_title_tag", 'Tìm sản phẩm'));
        $this->view->addGlobal('productSearchKeyword', $title);
        $this->view->addNav($this->lang->t('product_search_page_title_tag', 'Tìm sản phẩm'));
        $this->view->addNav($title);
        $this->view->render('Product/search', array(
            'listProduct'      => $listProduct,
            'listProductImgs'  => $listProductImgs,
            'successFilterMsg' => sprintf($this->lang->t('product_filter_success_msg', 'Có %d sản phẩm phù hợp với từ khóa [%s]'), count($listProduct), $title),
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

    public function filter()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $values           = array();
        $items            = array();
        $attrGroup        = $this->attributeGroupModel->getByObject(VSRequest::vs(0));
        $listAttribute    = $this->attributeModel->getByGroupId($attrGroup->getId());
        $productFilterIds = array();
        $flagGetAll       = true;
        $dataFilter       = array(
            'pagesize' => VSRequest::get('pagesize'),
            'sort'     => '',
        );

        if (!empty(VSRequest::get('property'))) {
            $productLabel     = $this->modelLabel->getByKey(VSRequest::get('property'));
            $productFilterIds = $productPropertyIds = $this->modelLabel->getObjectIds($this, array($productLabel->getId()));
        }

        if (!empty(VSRequest::get('sort'))) {
            switch (VSRequest::get('sort')) {
                case 'price_lowest':
                    $dataFilter['sort'] = 'price';
                    break;
                case 'price_highest':
                    $dataFilter['sort']  = 'price';
                    $dataFilter['order'] = 'DESC';
                    break;
                case 'name_az':
                    $dataFilter['sort'] = 'title';
                    break;
                case 'name_za':
                    $dataFilter['sort']  = 'title';
                    $dataFilter['order'] = 'DESC';
                    break;
                default:
                    $productLabel   = $this->modelLabel->getByKey(VSRequest::get('sort'));
                    $productSortIds = $this->modelLabel->getObjectIds($this, array($productLabel->getId()));

                    if (!empty(VSRequest::get('property')) && !empty($productPropertyIds)) {
                        $productFilterIds = array_intersect($productFilterIds, $productSortIds);
                    } elseif (!empty(VSRequest::get('property')) && empty($productPropertyIds)) {
                        $productFilterIds = array();
                    } else {
                        $productFilterIds = $productSortIds;
                    }
            }
        }

        foreach ($listAttribute as $attr) {
            $hasFilter  = false;
            $productIds = array();
            $attrGet    = VSRequest::get('attribute_' . $attr->getId());

            if (empty($attrGet)) {
                $attrGet = VSRequest::get($attr->getKey());
            }

            if (!empty($attrGet) && !is_array($attrGet)) {
                $flagGetAll = false;
                $hasFilter  = true;
                $values[]   = $attrGet;
                $productIds = $this->attributeModel->getObjectIdByValues($this, array($attrGet));
            }

            if (!empty($attrGet) && is_array($attrGet)) {
                foreach ($attrGet as $k => $v) {
                    if (empty($v)) {
                        unset($attrGet[$k]);
                    }
                }

                if (!empty($attrGet)) {
                    $flagGetAll = false;
                    $hasFilter  = true;
                    $items      = array_merge($items, $attrGet);
                    $productIds = $this->attributeItemModel->getObjectIdByIds($this, $attrGet);
                }
            }

            if (!$hasFilter) {
                continue;
            }

            if (empty($productIds)) {
                $productFilterIds = array();
                break;
            } elseif (empty($productFilterIds)) {
                $productFilterIds = $productIds;
            } else {
                $productFilterIds = array_intersect($productFilterIds, $productIds);

                if (empty($productFilterIds)) {
                    break;
                }
            }
        }

        if (!empty(VSRequest::get('property')) && empty($productPropertyIds)) {
            $productFilterIds = array();
            $flagGetAll       = false;
        }

        if (!empty(VSRequest::get('sort')) && isset($productSortIds)) {
            if (empty($productSortIds)) {
                $productFilterIds = array();
                $flagGetAll       = false;
            }
        }

        if (empty($productFilterIds) && $flagGetAll) {
            $listProduct = $this->model->getAll($dataFilter);
        } else {
            $listProduct = $this->model->getByIds($productFilterIds, $dataFilter);
        }

        $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));

        $this->view->addGlobal('filterValues', $values);
        $this->view->addGlobal('filterItems', $items);
        $this->view->setTitleTag($this->lang->t('product_filter_title_tag', 'Lọc sản phẩm'));
        $this->view->addNav($this->lang->t('product_filter_title_tag'));
        $this->view->render('Product/filter', array(
            'listProduct'      => $listProduct,
            'listProductImgs'  => $listProductImgs,
            'paging'           => $this->model->getPagingElements(),
            'successFilterMsg' => sprintf($this->lang->t('product_filter_success_msg', 'Có %s sản phẩm phù hợp với điều kiện lọc.'), count($listProduct)),
        ));
    }

    public function attribute()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attribute = VSRequest::vs(2);

        if (is_numeric($attribute)) {
            $productAttribute = $this->attributeModel->getItem(intval($attribute));
        } elseif (!($productAttribute = $this->attributeModel->getByKey($attribute))) {
            VSDebug::logError('attribute key not exist');
            VSRedirect::to('product');
        }

        if (!($attributeItem = $this->attributeItemModel->getItem(intval(VSRequest::vs(3))))) {
            VSDebug::logError('attribute item id not exist');
            VSRedirect::to('product');
        }

        $productIds      = $this->attributeItemModel->getObjectIdByIds($this, array($attributeItem->getId()));
        $listProduct     = $this->model->getByIds($productIds, VSSetting::s(VSRequest::vs(0) . '_attribute_pagesize', 16));
        $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));

        $this->view->make(array(
            'listProduct'     => $listProduct,
            'listProductImgs' => $listProductImgs,
            'paging'          => $this->model->getPagingElements(),
        ));
    }
}
