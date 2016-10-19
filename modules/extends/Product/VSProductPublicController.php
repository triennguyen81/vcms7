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

class VSProductPublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
        $this->modelCategory = VSModel::getInstance()->load('Category');
        $this->modelFile     = VSFile::getInstance();

        $this->modelCategory->setDataSetting(VSSetting::s('product_category_data', 1));

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);

        if (VSModule::checkInstall('Attribute')) {
            $this->modelAttribute      = VSModel::getInstance()->load('Attribute');
            $this->modelAttributeItem  = VSModel::getInstance()->load($this->modelAttribute, 'Item');
            $this->modelAttributeGroup = VSModel::getInstance()->load($this->modelAttribute, 'Group');
        }
    }

    private function __buildFiltersFromUrl($index = 0)
    {
        $filters        = array();
        $filterPartials = $this->request->from($index);
        foreach ($filterPartials as $partial) {
            $parts              = VSString::explode($partial, ":");
            $filters[$parts[0]] = VSString::explode($parts[1], ",");
        }

        return $filters;
    }

    public function priceRange()
    {
        $rangeString = $this->request->vs(2);
        $filters     = $this->__buildFiltersFromUrl(3);

        $range = VSArray::parseInt(VSString::explode($rangeString, "-"), false);

        try {
            $filters['visibility'] = array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH);
            $filters['sort']       = array('updated_at' => 'DESC');
            $filters['limit']      = VSSetting::s($this->request->vs(0) . "_pricerange_limit", 12);

            $products    = $this->model->getByPriceRange($range, $filters);
            $productImgs = $this->modelFile->getRepresentative('Product', array_keys($products));

            $this->modelAttribute->loadForObjects($products);

            $this->view->make(array(
                'products'    => $products,
                'productImgs' => $productImgs,
                'paging'      => $this->model->getPagingElements(),
            ));
        } catch (VSException $e) {
            VSRedirect::to('Product');
        }
    }

    public function bundle()
    {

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

    /**
     * View list categories of an category
     */
    public function categories()
    {
        $id = intval($this->request->vs(2));

        if (empty($id)) {
            $parentCategory = $this->modelCategory->getModuleRootCategory($this->request->vs(0));
        } else {
            $parentCategory = $this->modelCategory->getItem($id);
        }

        $categories   = $this->modelCategory->getChildren($parentCategory->getId());
        $categoryImgs = $this->modelFile->getRepresentative('Category', VSArray::keys($categories));

        $this->view->make(array(
            'parentCategory' => $parentCategory,
            'categories'     => $categories,
            'categoryImgs'   => $categoryImgs,
        ));
    }

    public function category()
    {
        $id = intval($this->request->vs(2));

        try {
            $category = $this->modelCategory->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        // $catePath = $this->modelCategory->getPath($id);

        // $this->view->setTitleTag($category->getTitleTag() . $this->lang->t('global_title_tag_suffix', ' | Vina Rèm'));
        // $this->view->setMetaDescription($category->getDescription());
        // $this->view->setMetaKeyword($category->getKeyword());

        // if (count($catePath) > 1) {
        //     array_shift($catePath);
        //     array_pop($catePath);
        // }
        //
        // foreach ($catePath as $c) {
        //     $this->view->addNav($c->getTitle(), $c->getPath());
        // }

        // if ($category->isLeaf()) {
        $products    = $this->model->getByCategory(array($id), VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
        $productImgs = VSFile::getInstance()->getRepresentative('Product', VSArray::keys($products));
        // } else {
        //     $listCateDescendantIds = $this->modelCategory->getDescendantIds($id);
        //     $listProducts          = $this->model->getByCategory($listCateDescendantIds, VSSetting::s(VSRequest::vs(0) . '_category_limit', 24));
        //     $listProductImgs       = VSFile::getInstance()->getRepresentative('Product', array_keys($listProducts));
        // }

        if (VSModule::checkInstall('Attribute')) {
            $this->modelAttribute->loadForObjects($products);
            // if ($groupSelected = $this->modelAttributeGroup->getByObject($this->modelCategory, $category->getId())) {
            //     $this->view->addGlobal('productAttributes', $this->modelAttribute->getByGroupId($groupSelected->getId(), false));
            // }
        }

        $this->view->make(array(
            'products'        => $products,
            'productCategory' => $category,
            'productImgs'     => $productImgs,
            'paging'          => $this->model->getPagingElements(),
        ));
    }

    public function detail()
    {
        $id = intval($this->request->vs(2));

        try {
            $product = $this->model->getItem($id, true);
        } catch (VSException $e) {
            $this->error404();
        }

        $this->model->setViewed($product->getId());

        if (isset($this->modelAttribute)) {
            $this->modelAttribute->loadForObjects(array($product->getId() => $product));
        }

        if (VSModule::checkInstall('Comment')) {
            $commentModel = VSModel::getInstance()->load('Comment');

            $this->view->addGlobal('productComments', $commentModel->getByObject($this, $product->getId()));
        }

        try {
            $modelFile               = VSFile::getInstance();
            $categories              = $this->modelCategory->getItemCategories($this, $id);
            $productInSameCategories = $this->model->getByCategory(array_keys($categories), VSSetting::s('product_related_limit', 24), $id);

            $productIds = VSArray::merge($id, array_keys($product->getRelatedProducts()), array_keys($productInSameCategories));
            $listFiles  = $modelFile->getRepresentative('Product', $productIds);

            $this->view->setTitle($product->getTitle());
            $this->view->setTitleTag($product->getTitleTag() ? $product->getTitleTag() : $product->getTitle());
            $this->view->setMetaDescription($product->getMetaDescription());
            $this->view->setMetaKeyword($product->getMetaKeyword() ? $product->getMetaKeyword() : $product->getTitle());

            $this->view->make(array(
                'product'                 => $product,
                'listProductImgs'         => $listFiles,
                'productImgs'             => $modelFile->getDataByListIds('Product', $id),
                'productInSameCategories' => $productInSameCategories,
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

    /**
     * Add favorite product.
     */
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
        $attrGroup        = $this->modelAttributeGroup->getByObject(VSRequest::vs(0));
        $listAttribute    = $this->modelAttribute->getByGroupId($attrGroup->getId());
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
                $productIds = $this->modelAttribute->getObjectIdByValues($this, array($attrGet));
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
                    $productIds = $this->modelAttributeItem->getObjectIdByIds($this, $attrGet);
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

    public function attributeGroup()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attributeGroupValue = $this->request->vs(2);

        try {
            if (is_numeric($attributeGroupValue)) {
                $attributeSetId = $attributeGroupValue;
            } elseif (!($attributeSetId = $this->modelAttributeGroup->getByKey($attributeGroupValue)->getId())) {
                throw new VSExcepion("Attribute group key not exist");
            }

            $productIds  = $this->modelAttributeGroup->getObjectIdsById($attributeSetId, $this);
            $products    = $this->model->getByIds($productIds);
            $productImgs = $this->modelFile->getRepresentative('Product', VSArray::keys($products));

            $this->view->render('Product/attribute.group', array(
                'products'    => $products,
                'productImgs' => $productImgs,
            ));
        } catch (VSException $e) {
            VSRedirect::to('product');
        }

    }

    /**
     * List items of an attribute.
     */
    public function attributeItems()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attributeParam = $this->request->vs(2);
        $groupParam     = $this->request->vs(3);
        $path           = $this->request->get('vs');

        if (is_numeric($attributeParam)) {
            $attributeId = intval($attributeParam);
        } elseif (!($attributeId = $this->modelAttribute->getByKey($attributeParam)->getId())) {
            VSDebug::logError('attribute key not exist');
            VSRedirect::to('product');
        }

        $attributeItems = $this->modelAttributeItem->getByAttributeId($attributeId, "title");
        $topItems       = $this->modelAttributeItem->getByAttributeId($attributeId, "order DESC", VSSetting::s('product_attribute_top_limit', 20));

        // $listProduct     = $this->model->getByIds($productIds, VSSetting::s(VSRequest::vs(0) . '_attribute_pagesize', 16));
        // $listProductImgs = $this->modelFile->getRepresentative('Product', array_keys($listProduct));

        $this->view->render('Product/attribute.items', array(
            'attributeItems' => $attributeItems,
            'topItems'       => $topItems,
            'attributeParam' => $attributeParam,
            'groupParam'     => $groupParam,
            'path'           => $path,
            // 'listProductImgs' => $listProductImgs,
            // 'paging'          => $this->model->getPagingElements(),
        ));
    }

    public function attribute()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attributeParam = VSRequest::vs(2);
        $attributeParam = VSRequest::vs(3);

        if (is_numeric($attributeParam)) {
            $attributeId = $attributeParam;
        } elseif (!($attributeId = $this->modelAttribute->getByKey($attributeParam)->getId())) {
            VSDebug::logError('attribute key not exist');
            VSRedirect::to('product');
        }

        $productIds  = $this->modelAttribute->getObjectIdsById($attributeId, $this, $attributeValue);
        $products    = $this->model->getByIds($productIds, VSSetting::s(VSRequest::vs(0) . '_attribute_pagesize', 16));
        $productImgs = $this->modelFile->getRepresentative('Product', VSArray::keys($products));

        $this->modelAttribute->loadForObjects($products);

        $this->view->make(array(
            'products'    => $products,
            'productImgs' => $productImgs,
            'paging'      => $this->model->getPagingElements(),
        ));
    }

    public function attributeitem()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attributeParam = $this->request->vs(2);
        $id             = $this->request->vs(3);
        $groupParam     = $this->request->vs(4);

        try {
            if (is_numeric($attributeParam)) {
                $attribute = $this->modelAttribute->getItem($attributeParam);
            } else {
                $attribute = $this->modelAttribute->getByKey($attributeParam);
            }

            $item = $this->modelAttributeItem->getItem($id);

            if (!empty($groupParam)) {
                if (is_numeric($groupParam)) {
                    $groupId = intval($groupParam);
                } elseif ($group = $this->modelAttributeGroup->getByKey($groupParam)) {
                    $groupId = $group->getId();
                }
            }

            if (empty($groupId)) {
                $productIds = $this->modelAttribute->getObjectIdsById($item->getAttributeId(), $this, $item->getId());
            } else {
                $dataFilters = array(
                    'visibility'       => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
                    'attribute_groups' => array($groupId),
                    'sort'             => array('updated_at' => 'DESC'),
                    'limit'            => VSSetting::s($this->request->vs(0) . "_attributeitem_limit", 12),
                );

                $products = $this->model->getByAttributeValue($attribute->getId(), $id, $dataFilters);
            }

            $this->modelAttribute->loadForObjects($products);
            $productImgs = $this->modelFile->getRepresentative('Product', array_keys($products));

            $this->view->render('Product/attribute.item', array(
                'products'    => $products,
                'productImgs' => $productImgs,
                'paging'      => $this->modelAttribute->getPagingElements(),
            ));
        } catch (VSException $e) {
            VSRedirect::to('product');
        }
    }
}
