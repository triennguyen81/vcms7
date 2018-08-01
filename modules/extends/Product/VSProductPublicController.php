<?php
/**
 * Class VSProductPublicController
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.3
 * @since VCMS 7.0, Product 1.0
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

        $this->model         = VSModel::load($this);
        $this->modelCategory = VSModel::load('Category');
        $this->modelFile     = VSFile::getInstance();

        // Load attribute model
        if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
            $this->modelAttribute = VSModel::load('Attribute');
        }

        // Module breadcrumb
        if (VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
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
            $parts = VSString::explode($partial, ':');
            if (!isset($parts[1])) {
                $filters[$parts[0]] = true;
            } elseif ($parts[1] == '') {
                continue;
            } else {
                $filters[$parts[0]] = VSString::explode($parts[1], ',');
            }

        }

        return $filters;
    }

    public function priceRange()
    {
        $rangeString = $this->request->vs(2);
        $filters     = $this->__buildFiltersFromUrl(3);

        if (!empty($rangeString)) {
            $range = VSArray::parseInt(VSString::explode($rangeString, '-'), false);
        } else {
            $range[0] = $this->request->get('from');
            $range[1] = $this->request->get('to');
        }

        try {
            $filters['visibility'] = array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH);
            $filters['sort']       = array('updated_at' => 'DESC');
            $filters['limit']      = VSSetting::s(VSRequest::vs(0) . '_pricerange_limit', 12);

            $products    = $this->model->getByPriceRange($range, $filters);
            $productImgs = $this->modelFile->getRepresentative('Product', array_keys($products));

            if (VSModule::checkInstall('Attribute')) {
                $modelAttribute = VSModel::load('Attribute');
                $modelAttribute->loadByObjects($products);
            }

            $this->view->render('product/pricerange', array(
                'products'    => $products,
                'productImgs' => $productImgs,
                'totalRows'   => $this->model->getTotalRows(),
                'from'        => $range[0],
                'to'          => $range[1],
            ));
        } catch (VSException $e) {
            VSRedirect::to('Product');
        }
    }

    public function bundle()
    {

    }

    public function quotation()
    {
        $vars       = [];
        $categories = [];
        if (VSSetting::s(VSRequest::vs(0) . '_public_quotation_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule(VSRequest::vs(0));
            // remove root category of this module
            VSArray::shift($categories);

            if (VSSetting::s(VSRequest::vs(0) . '_public_quotation_load_image_categories', 0)) {
                VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
            }

            $vars['categories'] = $categories;
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_quotation_load_recent_products', 1)) {
            $filters = array(
                'visibility' => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
                'limit'      => VSSetting::s(VSRequest::vs(0) . '_public_index_recent_limit', 12),
                'paging'     => true,
            );

            $products         = $this->model->getAll($filters);
            $vars['products'] = $products;
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_quotation_load_products_by_categories', 0) && !empty($categories)) {
            $limit                      = VSSetting::s(VSRequest::vs(0) . '_public_quotation_load_products_by_categories_limit', 10);
            $categorizeProducts         = $this->model->loadByTopLevelCategories($categories, $limit);
            $vars['categorizeProducts'] = $categorizeProducts;
        }

        // Request images for all products
        $allProducts = $this->model->getItems();
        VSFileHandler::requestFeatured('Product', VSArray::keys($allProducts));

        // For SEO and meta information
        $titleTagSuffix = ($this->request->get('page') > 1) ? ' - ' . $this->lang->t('global_page', 'Trang') . ' ' . $this->request->get('page') : '';

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_quotation_title', 'Sản phẩm'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_quotation_title_tag', 'Sản phẩm') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_quotation_meta_description', 'Sản phẩm'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_quotation_meta_keyword', 'sản phẩm, san pham, shop online'));
        // Set canonical URL
        $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias(VSRequest::vs(0)));

        $this->view->make($vars);
    }

    public function index()
    {
        $vars       = [];
        $categories = [];
        if (VSSetting::s(VSRequest::vs(0) . '_public_index_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule(VSRequest::vs(0));
            // remove root category of this module
            VSArray::shift($categories);

            if (VSSetting::s(VSRequest::vs(0) . '_public_index_load_image_categories', 0)) {
                VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
            }

            $vars['categories'] = $categories;
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_index_load_recent_products', 1)) {
            $filters = array(
                'visibility' => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
                'limit'      => VSSetting::s(VSRequest::vs(0) . '_public_index_recent_limit', 12),
                'paging'     => true,
            );

            $products         = $this->model->getAll($filters);
            $vars['products'] = $products;
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_index_load_categories_for_recent_products', 0) && !empty($products) && !empty($categories)) {
            $modelCateObj = VSModel::load($this->modelCategory, 'Object');
            $modelCateObj->mapItems($products, $categories);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_public_index_load_products_by_categories', 0) && !empty($categories)) {
            $limit                      = VSSetting::s(VSRequest::vs(0) . '_public_index_load_products_by_categories_limit', 10);
            $categorizeProducts         = $this->model->loadByTopLevelCategories($categories, $limit);
            $vars['categorizeProducts'] = $categorizeProducts;
        }

        // Request images for all products
        $allProducts = $this->model->getItems();
        VSFileHandler::requestFeatured('Product', VSArray::keys($allProducts));

        // For SEO and meta information
        $titleTagSuffix = ($this->request->get('page') > 1) ? ' - ' . $this->lang->t('global_page', 'Trang') . ' ' . $this->request->get('page') : '';

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_page_title', 'Sản phẩm'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Sản phẩm') . $titleTagSuffix);
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Sản phẩm'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'sản phẩm, san pham, shop online'));
        // Set canonical URL
        $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias(VSRequest::vs(0)));

        $this->view->make($vars);
    }

    /**
     * View list categories of an category
     */
    public function categories()
    {
        try {
            $categoryId = intval($this->request->vs(2));

            if (empty($categoryId)) {
                $parentCategory = $this->modelCategory->getModuleRoot(VSRequest::vs(0));
            } else {
                $parentCategory = $this->modelCategory->getItem($categoryId);
            }

            $categories = $this->modelCategory->getLevels($parentCategory->getId());
            VSArray::shift($categories);
            VSFileHandler::requestFeatured('Category', VSArray::keys($categories));

            $products = [];
            if (VSSetting::s('product_public_categories_load_products_for_leaves', 0)) {
                $leaves = [];
                foreach ($categories as $category) {
                    if ($category->isLeaf()) {
                        $leaves[$category->getId()] = $category;
                    }
                }

                $products = $this->model->loadByCategories($leaves);
                VSFileHandler::requestFeatured('Product', VSArray::keys($products));
            }

            // Get attribute
            if (VSModule::checkInstall('Attribute')) {
                $modelAttribute = VSModel::load('Attribute');
                $modelAttribute->loadByObjects($products);
                $modelAttribute->loadByObjects($categories);
                $modelAttribute->loadByObjects(array($parentCategory->getId() => $parentCategory));
            }

            // Get category path to build breadcrumb
            $categoryPath = $this->modelCategory->getPath($categoryId);
            /*if (!empty($categoryPath)) {
            VSArray::shift($categoryPath);
            }*/

            // Build breadcrumb
            foreach ($categoryPath as $pathItem) {
                $this->view->addNav($pathItem->getTitle(), $pathItem->getPath());
            }

            $this->view->setTitle($parentCategory->getTitle());
            $this->view->setTitleTag($parentCategory->getTitleTag() ? $parentCategory->getTitleTag() : $parentCategory->getTitle());
            $this->view->setMetaDescription($parentCategory->getDescription());
            $this->view->setMetaKeyword($parentCategory->getKeyword());
            // Set canonical URL
            $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias(VSRequest::vs(0) . '/categories/' . $parentCategory->getId()));

            $this->view->make(array(
                'parentCategory' => $parentCategory,
                'categories'     => $categories,
                'products'       => $products,
            ));
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->error404($this->lang->t('product_category_not_found', 'Danh mục mà bạn cần xem không tồn tại'));
        }
    }

    /**
     * Category action.
     */
    public function category()
    {
        $id = intval($this->request->vs(2));

        $categories = [];
        if (VSSetting::s(VSRequest::vs(0) . '_public_category_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule(VSRequest::vs(0));
            // remove root category of this module
            VSArray::shift($categories);

            if (VSSetting::s(VSRequest::vs(0) . '_public_category_load_image_categories', 0)) {
                VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
            }
        }

        // Get category
        try {
            $category = $this->modelCategory->getItem($id);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->error404($this->lang->t('product_category_not_found', 'Danh mục mà bạn cần xem không tồn tại'));
        }

        // Get category path to build breadcrumb
        $categoryPath = $this->modelCategory->getPath($id);
        VSArray::shift($categoryPath);
        // Build breadcrumb
        foreach ($categoryPath as $pathItem) {
            $this->view->addNav($pathItem->getTitle(), $pathItem->getPath());
        }

        // Set meta information
        // Title tag
        $titleTag = $category->getTitleTag();
        if (empty($titleTag)) {
            $titleTag = $category->getTitle();
        }

        $this->view->setTitleTag($titleTag);

        // Meta description
        $description = $category->getDescription();
        if (empty($description)) {
            $defaultText  = $this->lang->t('product_default_category_meta_description', 'Sản phẩm %s cao cấp chất lượng');
            $categoryText = $titleTag;
            $parentTitles = array();
            foreach ($categoryPath as $pathItem) {
                $parentTitles[] = $pathItem->getTitle();
            }
            $categoryText = $titleTag;
            if (!empty($parentTitles)) {
                $categoryText .= ' (' . VSString::implode(' - ', $parentTitles) . ')';
            }

            $description = sprintf($defaultText, $categoryText);
        }
        if (intval($this->request->get('page')) > 1) {
            $description .= '. ' . $this->lang->t('global_page', 'Trang') . ' ' . $this->request->get('page');
        }

        $this->view->setTitle($category->getTitle());
        $this->view->setTitleTag($category->getTitleTag() ? $category->getTitleTag() : $category->getTitle());
        $this->view->setMetaDescription($description);
        $this->view->setMetaKeyword($category->getKeyword());
        // Set canonical URL
        $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias(VSRequest::vs(0) . '/category/' . $category->getId(), VSPath::NON_REDIRECT));

        $categoryIds = [];
        if (VSSetting::s(VSRequest::vs(0) . '_public_category_get_product_in_descendants', 0)) {
            $descendants = $this->modelCategory->getDescendants($category->getId());
            $categoryIds = VSArray::keys($descendants);
        }
        $categoryIds[] = $id;

        // Get products
        $products = $this->model->getByCategoryIds($categoryIds, array(
            'limit'         => VSSetting::s(VSRequest::vs(0) . '_category_public_limit', 24),
            'paging'        => true,
            'sort'          => empty(VSRequest::get('sort')) ? '' : VSRequest::get('sort'),
            'load_category' => VSSetting::s(VSRequest::vs(0) . '_public_category_load_category_for_products', 0),
        ));

        if (VSSetting::s(VSRequest::vs(0) . '_public_category_load_recents', 0)) {
            $recentProducts = $this->model->getRecent(VSSetting::s(VSRequest::vs(0) . '_public_category_recents_limit', 10), VSArray::keys($products), VSSetting::s(VSRequest::vs(0) . '_public_category_load_categories_for_recent_products', 0));
            $this->view->addGlobal('recentProducts', $recentProducts);
            VSFileHandler::requestFeatured('Product', VSArray::keys($recentProducts));
        }

        VSFileHandler::requestFeatured('Category', $category->getId());
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        if (VSSetting::s(VSRequest::vs(0) . '_public_category_load_all_image', 0)) {
            VSFileHandler::request('Product', VSArray::keys($products));
        }

        // Get attribute
        if (VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::load('Attribute');
            $modelAttribute->loadByObjects($products);
            $modelAttribute->loadByObjects(array($category->getId() => $category));
        }

        $this->view->make(array(
            'products'        => $products,
            'productCategory' => $category,
            'categories'      => $categories,
        ));
    }

    /**
     * Detail action for product.
     */
    public function detail()
    {
        $productId = intval($this->request->vs(2));
        $vars      = array();

        // Get product
        try {
            $product         = $this->model->getItem($productId, true);
            $vars['product'] = $product;
            // Request image for product
            VSFileHandler::request('Product', $productId);
            // Loading documents
            // VSFileHandler::request('Product',$productId,'doc');

            // Get products in same categories
            if (VSSetting::s(VSRequest::vs(0) . '_public_detail_show_same_categories', 0)) {
                $sameCategories = $product->parents();

                $sameCategoryProducts = $this->model->getByCategoryIds(VSArray::keys($sameCategories), array(
                    'limit'         => VSSetting::s(VSRequest::vs(0) . '_public_detail_same_categories_limit', 12),
                    'load_category' => empty(VSSetting::s(VSRequest::vs(0) . '_public_detail_same_categories_load_category', 0)) ? false : true,
                    'ignore_ids'    => array($product->getId()),
                ));

                $vars['sameCategoryProducts'] = $sameCategoryProducts;
            }

            $products = $this->model->getItems();
            if (!empty($products)) {
                VSFileHandler::requestFeatured('Product', VSArray::keys($products));
            }

        } catch (VSException $e) {
            $this->error404();
        }
        // Set viewed
        $this->model->setViewed($product->getId());

        // Load attribute for products
        if (VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::load('Attribute');
            $modelAttribute->loadByObjects(array($product->getId() => $product));

            if (VSSetting::s(VSRequest::vs(0) . '_public_detail_load_attribute_for_related_products', 0)) {
                $modelAttribute->loadByObjects($product->getRelatedProducts());
            }

            if (!empty($sameCategoryProducts) && VSSetting::s(VSRequest::vs(0) . '_public_detail_load_attribute_for_same_category_products', 0)) {
                $modelAttribute->loadByObjects($sameCategoryProducts);
            }
        }

        try {
            // Build breadcrumb
            $lastCategory = $product->lastParent();
            if ($lastCategory instanceof VSCategoryEntity) {
                // Get category path to build breadcrumb
                $categoryPath = $this->modelCategory->getPath($lastCategory->getId());

                if (!VSSetting::s(VSRequest::vs(0) . '_public_detail_show_same_categories', 0) || !VSSetting::s(VSRequest::vs(0) . '_public_detail_same_categories_load_category', 0)) {
                    VSArray::shift($categoryPath);
                }

                // Build breadcrumb
                foreach ($categoryPath as $pathItem) {
                    $this->view->addNav($pathItem->getTitle(), $pathItem->getPath());
                }
            }

            if (VSSetting::s(VSRequest::vs(0) . '_public_detail_show_item_breadcrumb', 1)) {
                $this->view->addNav($product->getTitle(), $product->getItemSlug());
            }

            $this->view->setTitle($product->getTitle());
            $this->view->setTitleTag($product->getTitleTag() ? $product->getTitleTag() : $product->getTitle());
            // Generate meta description
            $metaDescription = $product->getDescription();
            // If user not input meta description, get article introduction
            if (empty($metaDescription)) {
                $metaDescription = $product->getIntro();
            }

            // If user also not input introduction, cut it from the beginning of content
            if (empty($metaDescription)) {
                $metaDescription = VSString::safeTruncate(
                    VSString::stripTags($product->getContent()), 320, ''
                );
            }
            $this->view->setMetaDescription($metaDescription);
            $this->view->setMetaKeyword($product->getMetaKeyword());
            // Set canonical URL
            $this->view->setCanonical(VSURL::base() . VSPath::getInstance()->getAlias(VSRequest::vs(0) . '/detail/' . $product->getId()));

            // Increase view
            if (VSSetting::s(VSRequest::vs(0) . 'public_detail_view_tracking', 0)) {
                $modelProductTracking = VSModel::load($this->model, 'Tracking');
                $modelProductTracking->increaseView($product);
            }

            $this->view->make($vars);
        } catch (VSException $e) {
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

    public function postSearch()
    {
        $params = $this->request->post();

        // Filter parameter with empty value
        foreach ($params as $k => $v) {
            if (empty($v)) {
                unset($params[$k]);
            }

        }

        VSRedirect::to('product/search?' . VSURL::serialize($params));
    }

    public function search()
    {
        $params = VSArray::removeKeys($this->request->get(), array('vs', 'page'));
        $title  = '';

        try {
            // Filter parameter with empty value
            foreach ($params as $k => $v) {
                if (empty($v)) {
                    unset($params[$k]);
                }

            }

            if (empty($params)) {
                throw new VSException('Không có giá trị tìm kiếm nào được yêu cầu', 'product_search_empty_parameter');
            }

            if (isset($params['keyword'])) {
                if (VSString::length($params['keyword']) < 3) {
                    throw new VSException('Bạn phải nhập vào ít nhất 4 ký tự để tìm kiếm', 'product_search_short_title');
                }

                $title = $params['keyword'];
                unset($params['keyword']);
            }

            if (empty($params)) {
                $products = $this->model->searchTitle($title);
            } else {
                if (empty($params['title'])) {
                    $params['title'] = $title;
                }

                if (empty($params['sku'])) {
                    $params['sku'] = $title;
                }

                if (!empty($params['category'])) {
                    if (!isset($params['categories'])) {
                        $params['categories'] = array();
                    }

                    $params['categories'] += array($params['category']);
                }

                $params['visibility'] = array(VSProductVisibility::SEARCH, VSProductVisibility::CATALOG_SEARCH);

                $products = $this->model->getAll($params);
            }

            VSFileHandler::requestFeatured('Product', VSArray::keys($products));
            if (VSSetting::s(VSRequest::vs(0) . '_public_search_load_all_image', 0)) {
                VSFileHandler::request('Product', VSArray::keys($products));
            }

            $totalRows = $this->model->getTotalRows();
            if ($totalRows > 0) {
                VSAlert::setSuccess(sprintf($this->lang->t('product_search_success', 'Tìm được <strong>%d</strong> sản phẩm với từ khoá <strong>%s</strong>.'), $totalRows, $title));
            } else {
                VSAlert::setSuccess(sprintf($this->lang->t('product_find_not_found', 'Không có sản phẩm nào phù hợp với từ khoá <strong>%s</strong>.'), $title));
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_search_page_title_tag', 'Tìm sản phẩm'));
        $this->view->addNav($this->lang->t('product_search_page_title_tag', 'Tìm sản phẩm'));
        if (!empty($title)) {
            $this->view->addNav($title);
        }

        $this->view->render('Product/search', array(
            'products'  => $products,
            'keyword'   => $title,
            'totalRows' => $totalRows,
        ));
    }

    private function __buildParameters($params = array())
    {
        $parts = array();
        foreach ($params as $param => $value) {
            if (in_array($param, array('vs', 'page'))) {
                continue;
            }

            $parts[] = $param . '=' . $value;
        }

        $paramString = '';
        if (!empty($parts)) {
            $paramString = VSString::implode('&', $parts);
        }

        return $paramString;
    }

    public function postFilter()
    {
        $data = $this->request->post();

        if (!empty($data['price_range'])) {
            $priceFrom = floatval(@$data['price_range'][0]);
            $priceTo   = floatval(@$data['price_range'][1]);

            if (empty($priceFrom) && empty($priceTo)) {
                VSArray::removeKeys($data, ['price_range']);
            }
        }

        $filters = $this->__buildFiltersFromUrl(2);
        $filters = VSArray::add($filters, $data);
        $filters = VSArray::removeNull($filters, true);

        if (isset($filters['special_price']) && isset($filters['no_special_price'])) {
            $filters = VSArray::removeKeys($filters, array('special_price', 'no_special_price'));
        }
        /*if (isset($filters['price_range'])
        && $filters['price_range'] == VSSetting::s('product_filter_price_min', 1000) . ',' . VSSetting::s('product_filter_price_max', 5000000)) {
        $filters = VSArray::removeKeys($filters, array('price_range'));
        }*/

        $filterPath = $this->__buildFilterPath($filters);

        // if(!empty($this->request->post())) $filterPath .= '?'.$this->__buildParameters($this->request->post());

        VSRedirect::to('product/filter' . $filterPath);
    }

    private function __buildFilterPath($filters = array())
    {
        $path   = '';
        $ignore = array('visibility', 'sort', 'limit');
        foreach ($filters as $key => $filter) {
            if (in_array($key, $ignore)) {
                continue;
            }

            if (is_array($filter)) {
                $path .= '/' . $key . ':' . VSString::implode(',', $filter);
            } else {
                $path .= '/' . $key . ':' . $filter;
            }

        }

        return $path;
    }

    private function __parseSorting($sort)
    {
        $sorts = array(
            'popular'       => array('order' => 'DESC'),
            'price_lowest'  => array('price' => 'ASC'),
            'price_highest' => array('price' => 'DESC'),
            'name_az'       => array('title' => 'ASC'),
            'name_za'       => array('title' => 'DESC'),
        );

        return $sorts[$sort];
    }

    /**
     * Filter action.
     */
    public function filter()
    {
        $filters = $this->__buildFiltersFromUrl(2);

        if (isset($filters['tpl'])) {
            $template  = current($filters['tpl']);
            $themePath = $this->view->getPath();
            $path      = $themePath . 'Product' . DS . $template . VIEW_EXT;
            if (!VSFile::exists($path)) {
                $template = 'filter';
            }

        } else {
            $template = 'filter';
        }

        $filters['visibility'] = array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH);

        // if($sort = $this->request->get('sort')) $filters['sort'] = $this->__parseSorting($sort);
        // else $filters['sort']       = array('updated_at' => 'DESC');

        if ($limit = $this->request->get('pagesize')) {
            $filters['limit'] = $limit;
        } else {
            $filters['limit'] = VSSetting::s(VSRequest::vs(0) . '_public_filter_limit', 12);
        }

        $filters['paging'] = true;
        $products          = $this->model->getAll($filters);
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        if (VSSetting::s(VSRequest::vs(0) . '_public_filter_load_all_image', 0)) {
            VSFileHandler::request('Product', VSArray::keys($products));
        }

        // Get attributes that allow filters
        $attributes = array();
        if (isset($this->modelAttribute) && VSSetting::s(VSRequest::vs(0) . '_public_filter_load_attributes', 1)) {
            $this->modelAttribute->loadByObjects($products);
            $attributes = $this->modelAttribute->getByFilter();
        }

        // Load categories
        if (VSSetting::s(VSRequest::vs(0) . '_public_filter_load_categories', 0)) {
            $categories = $this->modelCategory->getByModule(VSRequest::vs(0));

            if (VSSetting::s(VSRequest::vs(0) . '_public_filter_load_image_categories', 0)) {
                VSFileHandler::requestFeatured('Category', VSArray::keys($categories));
            }

            // remove root category of this module
            VSArray::shift($categories);
            $this->view->addGlobal('categories', $categories);
        }

        $totalRows = $this->model->getTotalRows();
        if ($totalRows > 0) {
            VSAlert::setSuccess(sprintf($this->lang->t('product_filter_success', 'Tìm được <strong>%d</strong> sản phẩm phù hợp.'), $totalRows));
        } else {
            VSAlert::setSuccess($this->lang->t('product_filter_not_found', 'Không có sản phẩm nào phù hợp.'));
        }

        // Build filter path
        $filterPath = $this->__buildFilterPath($filters);
        $this->view->setTitleTag($this->lang->t('product_filter_title_tag', 'Lọc sản phẩm'));
        $this->view->addNav($this->lang->t('product_filter_title_tag'));
        $this->view->render('Product/' . $template, array(
            'products'    => $products,
            'filters'     => $attributes,
            'filterItems' => $filters,
            'filterPath'  => $filterPath,
            'totalRows'   => $this->model->getTotalRows(),
        ));
    }

    public function attributeGroup()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attributeGroupValue = $this->request->vs(2);

        try {
            $modelAttribute      = VSModel::load('Attribute');
            $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');

            if (is_numeric($attributeGroupValue)) {
                $attributeSetId = $attributeGroupValue;
            } elseif (!($attributeSetId = $modelAttributeGroup->getByKey($attributeGroupValue)->getId())) {
                throw new VSExcepion('Attribute group key not exist');
            }

            $productIds  = $modelAttributeGroup->getObjectIdsById($attributeSetId, $this);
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

        $modelAttribute     = VSModel::load('Attribute');
        $modelAttributeItem = VSModel::load($modelAttribute, 'Item');

        if (is_numeric($attributeParam)) {
            $attributeId = intval($attributeParam);
        } elseif (!($attributeId = $modelAttribute->getByKey($attributeParam)->getId())) {
            VSDebug::logError('attribute key not exist');
            VSRedirect::to('product');
        }

        $attributeItems = $modelAttributeItem->getByAttributeId($attributeId, 'title');
        $topItems       = $modelAttributeItem->getByAttributeId($attributeId, 'order DESC', VSSetting::s('product_attribute_top_limit', 20));

        $this->view->render('Product/attribute.items', array(
            'attributeItems' => $attributeItems,
            'topItems'       => $topItems,
            'attributeParam' => $attributeParam,
            'groupParam'     => $groupParam,
            'path'           => $path,
        ));
    }

    public function attribute()
    {
        if (!VSModule::checkInstall('Attribute')) {
            VSRedirect::to('product');
        }

        $attributeParam = $this->request->vs(2);
        $attributeValue = $this->request->vs(3);

        $modelAttribute = VSModel::load('Attribute');

        if (is_numeric($attributeParam)) {
            $attributeId = $attributeParam;
        } elseif (!($attributeId = $modelAttribute->getByKey($attributeParam)->getId())) {
            VSDebug::logError('attribute key not exist');
            VSRedirect::to('product');
        }

        $limit      = VSSetting::s(VSRequest::vs(0) . '_attribute_pagesize', 12);
        $productIds = $modelAttribute->getObjectIdsById($attributeId, $this, $attributeValue, $limit);
        $products   = $this->model->getByIds($productIds, array(
            'pagesize'   => $limit,
            'visibility' => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
        ));

        $this->model->setPagingElements($modelAttribute->getPagingElements());

        $productImgs = $this->modelFile->getRepresentative('Product', VSArray::keys($products));

        $modelAttribute->loadByObjects($products);

        $this->view->make(array(
            'products'    => $products,
            'productImgs' => $productImgs,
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
            $modelAttribute      = VSModel::load('Attribute');
            $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');

            $groupId = 0;
            if (!empty($groupParam)) {
                if (is_numeric($groupParam)) {
                    $groupId = intval($groupParam);
                } elseif ($group = $modelAttribute->getByKey($groupParam)) {
                    $groupId = $group->getId();
                }
            }

            // Get attributes that allow filters
            $attributes = $modelAttribute->getByFilter($groupId);

            if (is_numeric($attributeParam)) {
                $attribute = $modelAttribute->getItem($attributeParam);
            } else {
                $attribute = $modelAttribute->getByKey($attributeParam);
            }

            if ($attribute === false) {
                throw new VSException(
                    'Không xác định được thuộc tính sản phẩm để hiển thị sản phẩm',
                    'product_attribute_undefined'
                );
            }

            $dataFilters = array(
                'visibility' => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
                'sort'       => array('updated_at' => 'DESC'),
                'limit'      => VSSetting::s(VSRequest::vs(0) . '_attributeitem_limit', 12),
            );
            if (!empty($groupId)) {
                $dataFilters['attribute_groups'] = array($groupId);
            }

            $products = $this->model->getByAttributeValue($attribute, $id, $dataFilters);
            $modelAttribute->loadByObjects($products);
            VSFileHandler::requestFeatured('Product', VSArray::keys($products));

            $this->view->render('Product/attribute.item', array(
                'products'     => $products,
                'filters'      => $attributes,
                'totalProduct' => $this->model->getTotalRows(),
            ));
        } catch (VSException $e) {
            VSRedirect::to('product');
        }
    }

    public function wishlist()
    {
        $products = [];

        if (VSModule::checkInstall('Rate') && VSModule::checkInstall('User')) {
            $modelRate = VSModel::load('Rate');
            $modelUser = VSModel::load('User');

            $userLogined = $modelUser->getLoggedIn();

            if ($userLogined instanceof VSUserEntity) {
                $products = $this->model->getByIds($modelRate->getObjectIdsByWishList($userLogined->getId(), $this));
                $modelRate->loadByObjects($modelUser->getLoggedIn(), $products);
            }
        }

        // Load attribute for products
        if (isset($this->modelAttribute) && VSSetting::s(VSRequest::vs(0) . '_public_wishlish_load_attributes', 0)) {
            $this->modelAttribute->loadByObjects($products);
        }

        VSFileHandler::requestFeatured('Product', VSArray::keys($products));

        $this->view->addNav($this->lang->t('product_wishlist_breadcrumb', 'Sản phẩm yêu thích'));
        $this->view->make([
            'products' => $products,
        ]);
    }
}
