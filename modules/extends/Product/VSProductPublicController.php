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

        $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
        $this->view->addNav($this->lang->t($this->request->vs(0) . "_nav", ucfirst($this->request->vs(0))), $link);

        if (VSModule::checkInstall('Attribute')) {
            $this->modelAttribute      = VSModel::getInstance()->load('Attribute');
            $this->modelAttributeItem  = VSModel::getInstance()->load($this->modelAttribute, 'Item');
            $this->modelAttributeGroup = VSModel::getInstance()->load($this->modelAttribute, 'Group');
        }
    }

    /**
     * Build filter parameters from url.
     * @param  integer $index - Index of vs param to extract from till the end.
     * @return array         - List of filter params and its value.
     */
    private function __buildFiltersFromUrl($index = 0)
    {
        $filters        = array();
        $filterPartials = $this->request->from($index);
        foreach ($filterPartials as $partial) {
            $parts              = VSString::explode($partial, ":");
            if(!isset($parts[1])) $filters[$parts[0]] = true;
            else $filters[$parts[0]] = VSString::explode($parts[1], ",");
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
        $titleTagSuffix  = $this->request->get('page') ? ' - ' . $this->lang->t('global_page', 'trang') . $this->request->get('page') : '';

        $this->view->setTitle($this->lang->t($this->request->vs(0) . "_page_title", 'Sản phẩm'));
        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . "_page_title_tag", 'Sản phẩm') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t($this->request->vs(0) . '_meta_description', 'Sản phẩm'));
        $this->view->setMetaKeyword($this->lang->t($this->request->vs(0) . '_meta_keyword', 'sản phẩm, san pham, shop online'));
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
        $products    = $this->model->getByCategoryIds(array($id), VSSetting::s($this->request->vs(0) . '_category_limit', 24));
        $productImgs = VSFile::getInstance()->getRepresentative('Product', VSArray::keys($products));
        // } else {
        //     $listCateDescendantIds = $this->modelCategory->getDescendantIds($id);
        //     $listProducts          = $this->model->getByCategory($listCateDescendantIds, VSSetting::s($this->request->vs(0) . '_category_limit', 24));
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

    /**
     * Detail action for product.
     */
    public function detail()
    {
        $id = intval($this->request->vs(2));

        try {
            $product = $this->model->getItem($id, true);
        } catch (VSException $e) {
            $this->error404();
        }

        $this->model->setViewed($product->getId());

        // Load attribute & group
        if (isset($this->modelAttribute)) {
            $this->modelAttribute->loadForObjects(array($product->getId() => $product));
            $this->modelAttributeGroup->loadForObjects(array($product->getId() => $product));
        }

        if (VSModule::checkInstall('Comment')) {
            $commentModel = VSModel::getInstance()->load('Comment');

            $this->view->addGlobal('productComments', $commentModel->getByObject($this, $product->getId()));
        }

        try {
            $modelFile               = VSFile::getInstance();
            $categories              = $this->modelCategory->getItemCategories($this, $id);
            // Get product in same category
            $filters = array(

            );
            $productInSameCategories = $this->model->getByCategoryIds(VSArray::keys($categories));

            $productIds = VSArray::merge($id, array_keys($product->getRelatedProducts()), array_keys($productInSameCategories));

            $this->view->setTitle($product->getTitle());
            $this->view->setTitleTag($product->getTitleTag() ? $product->getTitleTag() : $product->getTitle());
            $this->view->setMetaDescription($product->getMetaDescription());
            $this->view->setMetaKeyword($product->getMetaKeyword() ? $product->getMetaKeyword() : $product->getTitle());

            $this->view->make(array(
                'product'                 => $product,
                'productImages'             => $modelFile->getDataByListIds('Product', $id),
                'productInSameCategories' => $productInSameCategories,
            ));

        } catch (VSException $e) {
            VSRedirect::to($this->request->vs(0));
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
        $moduleName = VSModule::parse($this->request->vs(2));
        $itemId     = $this->request->vs(3);
        $productId  = intval($this->request->vs(4));

        $listProductsObjects = $this->model->getByObject($moduleName, $itemId);

        if (!array_key_exists($productId, $listProductsObjects)) {
            if ($this->modelBackend->addObjects($moduleName, $itemId, array($productId))) {
                $this->setMessage($this->lang->t('product_add_object_' . strtolower($moduleName), 'Đã thêm sản phẩm vào danh sách yêu thích.'));
            }
        }

        VSRedirect::to($this->request->referrer());
    }

    public function search()
    {
        $this->doSearch($this->request->get());
    }

    public function postSearch()
    {
        $this->doSearch($this->request->post());
    }

    public function doSearch($params = array())
    {
        try {
            // Filter parameter with empty value
            foreach($params as $k => $v) {
                if(empty($v)) unset($params[$k]);
            }

            if(empty($params)) {
                throw new VSEXception("Không có giá trị tìm kiếm nào được yêu cầu",'product_search_empty_parameter');
            }

            if(isset($params['keyword'])) {
                if(VSString::length($params['keyword']) < 3) {
                    throw new VSException("Bạn phải nhập vào ít nhất 4 ký tự để tìm kiếm",'product_search_short_title');
                }

                $title = $params['keyword'];
                unset($params['keyword']);
            }

            if(empty($params)) {
                $products     = $this->model->searchTitle($title);
            }
            else {
                if(empty($params['title'])) $params['title'] = $title;
                if(empty($params['sku'])) $params['sku'] = $title;

                $params['visibility'] = array(VSProductVisibility::SEARCH,VSProductVisibility::CATALOG_SEARCH);
                $params['sort'] = array('updated_at' => 'DESC');

                $products = $this->model->getAll($params);
            }

            $productImgs = $this->modelFile->getRepresentative('Product', array_keys($products));
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->setTitleTag($this->lang->t($this->request->vs(0) . "_search_page_title_tag", 'Tìm sản phẩm'));
        $this->view->addGlobal('productSearchKeyword', $title);
        $this->view->addNav($this->lang->t('product_search_page_title_tag', 'Tìm sản phẩm'));
        $this->view->addNav($title);
        $this->view->render('Product/search', array(
            'products'      => $products,
            'productImgs'  => $productImgs,
            'successFilterMsg' => sprintf($this->lang->t('product_filter_success_msg', 'Có %d sản phẩm phù hợp với từ khóa [%s]'), count($products), $title),
        ));
    }

    private function __buildParameters($params = array()) {
        $parts = array();
        foreach($params as $param => $value) {
            if(in_array($param,array('vs','page'))) continue;
            $parts[] = $param."=".$value;
        }

        $paramString = "";
        if(!empty($parts)) $paramString = VSString::implode("&",$parts);

        return $paramString;
    }

    public function postFilter()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $filters = VSArray::removeNull($this->__buildFiltersFromUrl(2),true);
        $filterPath = $this->__buildFilterPath($filters);

        if(!empty($this->request->post())) $filterPath .= "?".$this->__buildParameters($this->request->post());

        VSRedirect::to('product/filter'.$filterPath);
    }

    private function __buildFilterPath($filters = array()) {
        $path = "";
        $ignore = array('visibility','sort','limit');
        foreach($filters as $key => $filter) {
            if(in_array($key,$ignore)) continue;
            $path .= "/".$key.":".VSString::implode(",",$filter);
        }

        return $path;
    }

    private function __parseSorting($sort) {
        $sorts = array(
            'popular' => array('order' => 'DESC'),
            'price_lowest' => array('price' => 'ASC'),
            'price_highest' => array('price' => 'DESC'),
            'name_az' => array('title' => 'ASC'),
            'name_za' => array('title' => 'DESC')
        );

        return $sorts[$sort];
    }

    /**
     * Filter action.
     */
    public function filter()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $filters = $this->__buildFiltersFromUrl(2);

        if(isset($filters['tpl'])) {
            $template = current($filters['tpl']);
            $themePath  = $this->view->getPath();
            $path = $themePath."Product".DS.$template.VIEW_EXT;
            if(!VSFile::exists($path)) $template = "filter";
        }
        else $template = "filter";

        $filters['visibility'] = array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH);

        if($sort = $this->request->get('sort')) $filters['sort'] = $this->__parseSorting($sort);
        else $filters['sort']       = array('updated_at' => 'DESC');

        if($limit = $this->request->get('pagesize')) $filters['limit'] = $limit;
        else $filters['limit']      = VSSetting::s($this->request->vs(0) . "_pricerange_limit", 12);

        $products = $this->model->getAll($filters);
        $productImgs = $this->modelFile->getRepresentative('Product', VSArray::keys($products));
        $this->modelAttribute->loadForObjects($products);

        // Get attributes that allow filters
        $attributes = $this->modelAttribute->getByFilter();
        // Build filter path
        $filterPath = $this->__buildFilterPath($filters);//ddd($filters,$filterPath);
        $this->view->setTitleTag($this->lang->t('product_filter_title_tag', 'Lọc sản phẩm'));
        $this->view->addNav($this->lang->t('product_filter_title_tag'));
        $this->view->render('Product/'.$template,array(
            'products'      => $products,
            'productImgs'  => $productImgs,
            'paging'           => $this->model->getPagingElements(),
            'paramString' => $this->__buildParameters($this->request->get()),
            'filters'   => $attributes,
            'filterItems' => $filters,
            'filterPath' => $filterPath,
            'totalProduct' => $this->model->getTotalRows(),
            'successFilterMsg' => sprintf($this->lang->t('product_filter_success_msg', 'Có %s sản phẩm phù hợp với điều kiện lọc.'), $this->model->getTotalRows()),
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

        // $listProduct     = $this->model->getByIds($productIds, VSSetting::s($this->request->vs(0) . '_attribute_pagesize', 16));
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

        $attributeParam = $this->request->vs(2);
        $attributeParam = $this->request->vs(3);

        if (is_numeric($attributeParam)) {
            $attributeId = $attributeParam;
        } elseif (!($attributeId = $this->modelAttribute->getByKey($attributeParam)->getId())) {
            VSDebug::logError('attribute key not exist');
            VSRedirect::to('product');
        }

        $productIds  = $this->modelAttribute->getObjectIdsById($attributeId, $this, $attributeValue);
        $products    = $this->model->getByIds($productIds, VSSetting::s($this->request->vs(0) . '_attribute_pagesize', 16));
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
            $groupId = 0;
            if (!empty($groupParam)) {
                if (is_numeric($groupParam)) {
                    $groupId = intval($groupParam);
                } elseif ($group = $this->modelAttributeGroup->getByKey($groupParam)) {
                    $groupId = $group->getId();
                }
            }

            // Get attributes that allow filters
            $attributes = $this->modelAttribute->getByFilter($groupId);

            if (is_numeric($attributeParam)) {
                $attribute = $this->modelAttribute->getItem($attributeParam);
            } else {
                $attribute = $this->modelAttribute->getByKey($attributeParam);
            }

            if($attribute===false)
                throw new VSException(
                    "Không xác định được thuộc tính sản phẩm để hiển thị sản phẩm",
                    'product_attribute_undefined'
                );

            // $item = $this->modelAttributeItem->getItem($id);

            $dataFilters = array(
                'visibility'       => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
                'sort'             => array('updated_at' => 'DESC'),
                'limit'            => VSSetting::s($this->request->vs(0) . "_attributeitem_limit", 12),
            );
            if (!empty($groupId)) {
                $dataFilters['attribute_groups'] = array($groupId);
            }

            $products = $this->model->getByAttributeValue($attribute->getId(), $id, $dataFilters);
            $this->modelAttribute->loadForObjects($products);
            $productImgs = $this->modelFile->getRepresentative('Product', array_keys($products));

            $this->view->render('Product/attribute.item', array(
                'products'    => $products,
                'productImgs' => $productImgs,
                'paging'      => $this->model->getPagingElements(),
                'filters'     => $attributes,
                'totalProduct' => $this->model->getTotalRows()
            ));
        } catch (VSException $e) {
            VSRedirect::to('product');
        }
    }
}
