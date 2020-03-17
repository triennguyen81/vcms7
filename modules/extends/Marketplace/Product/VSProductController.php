<?php

class VSMarketplaceProductController {
    private static $__instance = null;
    public $model;
    public $view;

    public function configuration() {
        require_once VS_EXTEND_PATH.'Product'.DS.'Configurable'.DS.'VSProductConfigurable'.PHP_EXT;
        
        $modelProduct = VSModel::load($this->model, 'Product');
        return VSProductConfigurable::getInstance($this, $modelProduct)->process(3);
    }

    public function postConfiguration() {
        VSJson::process(function() {
            $result['html'] = $this->configuration();
            
            return $result;
        });
    }

    public function create():void {
        $categoryId = $this->request->vs(3);

        try {
            $modelCategory = VSModel::load('Category');
            $category = $modelCategory->getItem($categoryId);
            // Only allow to create product in last level category
            if(!$category->isLeaf()) {
                throw new VSException(
                    'Danh mục mà bạn chọn không được phép thêm sản phẩm',
                    'marketplace_product_create_category_not_permit'
                );
            }

            $categories = $modelCategory->getPath($categoryId);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('marketplace/product/selectcategory');
        }

        // View setting
        $this->view->setTitle($this->lang->t('product_add_title', 'Thêm sản phẩm'));
        $this->view->removeNavByIndex(1);
        $this->view->addNav($this->lang->t('product_nav_mine', 'Sản phẩm của tôi'), 'product/mine');

        $this->view->render('Marketplace/Product/form', [
            'categories' => $categories,
            'productType' => VSProductType::CONFIGURABLE
        ]);
    }

    public function selectCategory():void {
        $categoryId = $this->request->vs(3);
        $modelCategory = VSModel::load('Category');
        $category = null;
        if(!empty($categoryId)) {
            try {
                $category = $modelCategory->getItem($categoryId);
            }
            catch(VSException $e) {
                VSAlert::setError(
                    $this->lang->t('marketplace_select_category_not_found', 'Không tìm thấy danh mục mà bạn yêu cầu')
                );

                VSRedirect::to('marketplace/product/selectcategory');
            }

            $categories = $modelCategory->getChildren($categoryId);
        }
        else {
            $categories = $modelCategory->getTopLevelOfModule('Product');
        }
        
        $this->view->render('Marketplace/Product/add.selectcategory', [
            'categories' => $categories,
            'selectedCategory' => $category
        ]);
    }

    /**
     * Display product search result pages.
     *
     * @return void
     */
    public function search():void {
        $params = VSArray::removeEmpty(VSArray::removeKeys($this->request->get(), ['vs', 'page']));
        $title  = '';

        try {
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
                $products = $this->model->searchTitle($title, true);
            } else {
                if (empty($params['title'])) {
                    $params['title'] = $title;
                }

                if (empty($params['sku'])) {
                    $params['sku'] = $title;
                }

                if (!empty($params['category'])) {
                    if (!isset($params['categories'])) {
                        $params['categories'] = [];
                    }

                    $params['categories'] += [$params['category']];
                }

                $params['visibility'] = [VSProductVisibility::SEARCH, VSProductVisibility::CATALOG_SEARCH];
                $params['paging'] = true;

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

        // Get tags
        // $modelTag = VSModel::load('Tag');
        // $tags     = $modelTag->getPopular(VSSetting::s(VSRequest::vs(0) . '_public_detail_tags_limit', 20), 'quantity');

        $this->view->render('Marketplace/Product/add.search.result',[
            'products'  => $products,
            'keyword'   => $title,
            'totalRows' => $totalRows,
            'tags'      => $tags,
        ]);
    }

    /**
     * Perform searching product to start selling product.
     * This one just parse parameters and redirect to GET action to render search result pages.
     *
     * @return void
     */
    public function postSearch():void {
        // Remove empty value
        $params = VSArray::removeEmpty($this->request->post(), true);
        VSRedirect::to('marketplace/product/search?' . VSURL::serialize($params));
    }

    /**
     * Just display simple search form. Creating product first step.
     *
     * @return void
     */
    public function add():void {
        $modelCategory = VSModel::load('Category');
        $categories = $modelCategory->getTopLevelOfModule('Product');
        
        $this->view->render('Marketplace/Product/add.search.form', [
            'categories' => $categories
        ]);
    }

    /**
     * GetInstance
     * @return $__instance
     */

    public static function getInstance(VSControllerPublic $controller)
    {
        if (null === self::$__instance) {
            self::$__instance = new self($controller);
        }

        return self::$__instance;
    }

    public function __construct(VSControllerPublic $controller) {
        $this->view = $controller->view;
        $this->model = $controller->model;
        $this->request = $controller->request;
        $this->lang = $controller->lang;
    }
}