<?php

class VSMarketplaceProductController
{
    private static $__instance = null;

    /**
     * Marketplace product model
     *
     * @var VSMarketplaceProductModel
     */
    public $model;
    public $view;

    /**
     * View detail of a product by it's owner.
     * This is different than detail action for end-users.
     */
    public function view() {
        $user = VSUserLoginHandler::check();
        $productId = $this->request->vs(3);

        try {
            $product = $this->model->getItem($productId);
            //ddd($this->model->getRelatedProducts($product));
            VSFileHandler::request('Product', [ $product->getId() ]);
            VSFileHandler::requestFeatured('Product', VSArray::keys($product->getRelatedProducts()));
            $this->view->render('Marketplace/Product/view', [
                'product' => $product
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('marketplace/product/mine');
        }
    }

    public function postSelectAttributeGroup(): void
    {
        VSJson::process(function () {
            $groupId = $this->request->post('group_id');

            $modelAttribute = VSModel::load('Attribute');
            $attributes = $modelAttribute->getByGroupId($groupId, [
                'visibility' => VSAttributeVisibility::DISPLAY
            ]);

            $result['html'] = $this->view->render('Marketplace/Product/Form/attributes.input', [
                'attributes' => $attributes,
            ], false);

            return $result;
        });
    }

    /**
     * Delete a product
     *
     * @return void
     */
    public function postDelete()
    {
        VSJson::process(function () {
            // Check login user but throw exception to return to json response
            VSUserLoginHandler::check('', true);

            $productId = $this->request->post('product_id');

            $this->model->start();
            $product = $this->model->remove($productId);
            $this->model->end();

            $result['message'] = VSString::format(
                $this->lang->t('product_delete_success', 'Sản phẩm <b>%s</b> (#%d) đã được xóa thành công!'),
                $product->getTitle(), $product->getId()
            );

            return $result;
        });
    }

    public function postSaveAttributevalue()
    {
        VSJson::process(function () {
            $productId = $this->request->post('product_id');
            $attributeId = $this->request->post('id');
            $value = $this->request->post('value');

            $modelAttribute = VSModel::load('Attribute', '', true);

            $modelAttribute->start();
            $modelAttribute->editValue($attributeId, 'Product', $productId, $value);
            $modelAttribute->end();
        });
    }

    public function edit(): void
    {
        try {
            $user = VSUserLoginHandler::check();

            $modelSeller = VSModel::load('Marketplace');
            $sellerProfile = $modelSeller->loadSellerProfileByUser($user);

            $productId = $this->request->vs(3);
            $modelOwner = VSModel::load($modelSeller, 'SellerProduct');
            $modelOwner->check($sellerProfile, $productId);

            $product = $this->model->getItem($productId);

            $vars = [
                'returnURL' => VSString::replace($this->request->referrer(), VSURL::base()),
                'productType' => $product->getType(),
                'product' => $product,
            ];

            $modelAttribute = VSModel::load('Attribute');
            $modelAttributeGroup = VSModel::load($modelAttribute, 'AttributeGroup');
            $modelAttributeItem = VSModel::load($modelAttribute, 'AttributeItem');

            $vars['attributeGroup'] = $attributeGroup = $modelAttributeGroup->getByObject($product);
            // On adding action, group have been selected
            if (null !== $attributeGroup) {
                $attributeGroup->setObject($product);
                $vars['attributes'] = $modelAttribute->getByGroupId($attributeGroup->getId(), [
                    'visibility' => VSAttributeVisibility::DISPLAY
                ]);

                $modelAttribute->loadByObjects([$product->getId() => $product]);
            } else {
                // Load attribute and group for products with selected category
                try {
                    $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
                    //$attributeGroups = $modelAttributeGroup->getByCategory($category);

                    $vars['attributeSets'] = $attributeGroups;
                } catch (VSException $e) {}
            }

            $this->view->removeNavByIndex(1);
            $this->view->render('Marketplace/Product/form', $vars);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('marketplace/product/mine');
        }
    }

    public function postGenerateSku(): void
    {
        require_once VS_EXTEND_PATH . 'Marketplace' . DS . 'Libraries' . DS . 'VSProduct' . PHP_EXT;

        VSJson::process(function () {
            $title = $this->request->post('title');
            $sku = VSProduct::GenerateSKU($title);

            return ['sku' => $sku];
        });
    }

    public function mine(): void
    {
        $user = VSUserLoginHandler::check();
        $profile = VSSeller::checkProfile($user);

        $limit = $this->request->get('limit');
        if (empty(intval($limit))) {
            $limit = VSSetting::s('marketplace_product_limit', 20);
        }

        $products = $this->model->getBySeller($profile, [
            'limit' => $limit,
        ]);

        VSFileHandler::requestFeatured('Product', VSArray::keys($products));

        $this->view->setTitle($this->lang->t('product_mime_title', 'Sản phẩm'));
        $this->view->removeNavByIndex(1);

        $this->view->render('Marketplace/Product/mine', [
            'products' => $products,
            'limit' => $limit,
        ]);
    }

    public function postSave()
    {
        // User must login to do this action
        VSUserLoginHandler::check();

        $productId = $this->request->vs(3);
        // Loading product, just in case this is edit process
        $modelPath = VSModel::load('Path');
        $product = null;
        if (!empty($productId)) {
            try {
                $product = $this->model->getItem($productId);
            } catch (VSException $e) {
                $product = null;
            }
        }

        $this->validate->filterRules([
            'title' => 'sanitize_string',
            'sku' => 'sanitize_string',
            'slug' => 'sanitize_string',
            'title_tag' => 'sanitize_string',
            'meta_keyword' => 'sanitize_string',
            'meta_description' => 'sanitize_string',
            'status' => 'sanitize_numbers',
        ]);

        $valid = [
            'title' => 'required',
            'sku' => 'required',
        ];

        $data = $this->validate->run($this->request->post(), $valid, false);
        $errors = $this->validate->getErrors($this);
        // Check duplicated sku
        $sku = $this->request->post('sku');
        if (VSSetting::s('product_check_duplicate_sku', 0) && $this->model->hasSKU($sku, $productId)) {
            $errors['sku'] = $this->lang->t('product_duplicated_sku', 'Mã sản phẩm đã tồn tại, vui lòng nhập lại mã khác');
        } else {
            // Check if user input too long SKU
            $data['sku'] = trim($sku);
            $skuLength = 50;
            if (strlen($data['sku'] > $skuLength)) {
                $data['sku'] = substr($data['sku'], 0, $skuLength);
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('product_long_sku_warning', 'Mã sản phẩm bạn nhập dài hơn %d ký tự, hệ thống tự động cắt bớt thành %s'),
                    $skuLength, $data['sku']
                ));
            }
        }

        if (empty($errors)) {
            try {
                // Converting date
                $data['special_from'] = empty($data['special_from']) ? date('Y-m-d h:i:s', time()) : VSDateTime::parseInputDate($data['special_from']);
                $data['special_to'] = empty($data['special_to']) ? date('Y-m-d h:i:s', time()) : VSDateTime::parseInputDate($data['special_to']);

                // Add or edit product need to be moderated
                $data['is_approved'] = VSProductModerate::AWAITING;
                
                // Parse image data to file data for file auto add data
                if (!empty($data['images'])) {
                    foreach ($data['images'] as $fileId) {
                        if (empty(intval($fileId))) {
                            continue;
                        }

                        $data['files']['object']['product']['image'][$fileId]['file_id'] = $fileId;
                    }

                    // If user don't choose featured, set the first one
                    if (empty($data['files']['featured']['product']['image'])) {
                        $data['files']['featured']['product']['image'] = VSArray::first($data['images']);
                    }

                    unset($data['images']);
                }

                $this->model->start();
                
                if (null === $product) {
                    $data['slug'] = VSPath::doSlug($data['title']);
                    $product = $this->model->add($data, ['add_file' => true]);
                    // Add product path
                    $modelPath = VSModel::load('Path');
                    $modelPath->addPath($product);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('product_add_success', 'Thêm sản phẩm mới <b>%s (#%d)</b> thành công!'),
                        $product->getTitle(), $product->getId()
                    ));
                } else {

                    $updatedProduct = $this->model->edit($productId, $data);
                    // Set real path of product
                    $realPath = $this->request->vs(0) . '/detail/' . $product->getId();
                    // Deleting cache
                    VSCache::delete($realPath);
                    // Set success message
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('product_edit_success', 'Sản phẩm <b>%s (#%d)</b> được cập nhật thành công!'),
                        $product->getTitle(), $product->getId()
                    ));

                    if (VSSetting::s(VSRequest::vs(0) . '_seo_use_slug', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($product, $updatedProduct);
                    }
                }

                // if ($product->isConfigurable() && VSSetting::s('product_configuration_price', 0) == 0) {
                //     $this->model->syncConfigurablePrice($product);
                // }

                // Add successfully, commit transaction
                $this->model->end();
                // Redirect to user product main page
                $returnURL = $this->request->post('return');
                if (empty($returnURL)) {
                    $returnURL = 'marketplace/product/mine';
                }

                VSRedirect::to($returnURL);
            } catch (VSException $e) {
                // Rollback transaction if there is error
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            // Getting pure submited data
            $data = $this->request->post();

            $vars = [
                'productType' => VSProductType::CONFIGURABLE,
                'product' => $this->model->parseInput($data),
                'returnURL' => $this->request->post('return'),
            ];

            if (null === $product) {
                $categoryId = VSArray::last($data['product_categories']);
                $vars['categories'] = $this->__getCategoryPath($categoryId);
                // Load attribute and group for products with selected category
                try {
                    $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
                    $vars['attributeSets'] = $modelAttributeGroup->getByCategory($category);

                    $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];
                    // In case add form submited
                    if ($groupSelectedId) {
                        // Just make sure the group existed in database
                        $groupSelected = $modelAttributeGroup->getItem($groupSelectedId);
                        $attributes = $modelAttribute->getByGroupId($groupSelected->getId());

                        $attributeValues = [];
                        foreach ($attributes as $attribute) {
                            if (!isset($data['attribute_' . $attribute->getId()])) {
                                continue;
                            }

                            $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                        }

                        $vars['attributeGroupSelected'] = $groupSelectedId;
                        $vars['attributes'] = $attributes;
                        $vars['attributeValues'] = $attributeValues;
                    }
                } catch (VSException $e) {}

                $this->view->addNav($this->lang->t('product_create_title', 'Tạo sản phẩm mới'));
            } else {
                $this->view->addNav($this->lang->t('product_edit_title', 'Cập nhật sản phẩm'));
            }

            VSAlert::setError($errors);
            $this->view->render('Marketplace/Product/form', $vars);
        }
    }

    public function configuration()
    {
        require_once VS_EXTEND_PATH . 'Product' . DS . 'Configurable' . DS . 'VSProductConfigurable' . PHP_EXT;

        return VSProductConfigurable::getInstance($this, $this->model)->process(3);
    }

    public function postConfiguration()
    {
        VSJson::process(function () {
            $result['html'] = $this->configuration();

            return $result;
        });
    }

    /**
     * Get category path of selected category.
     *
     * @param integer $categoryId
     * @return array
     */
    private function __getCategoryPath($categoryId = 0): array
    {
        try {
            // Load selected category
            $modelCategory = VSModel::load('Category');
            $category = $modelCategory->getItem($categoryId);
            // Only allow to create product in last level category
            if (!$category->isLeaf()) {
                throw new VSException(
                    'Danh mục mà bạn chọn không được phép thêm sản phẩm',
                    'marketplace_product_create_category_not_permit'
                );
            }

            $categories = $modelCategory->getPath($categoryId);
            // Load categories attribute, especially SKU to generate SKU prefix for product
            $modelAttribute = VSModel::load('Attribute');
            $modelAttribute->loadByObjects($categories);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('marketplace/product/selectcategory');
        }

        return $categories;
    }

    public function create(): void
    {
        $categoryId = $this->request->vs(3);
        $categories = $this->__getCategoryPath($categoryId);

        $vars = [
            'productType' => VSProductType::CONFIGURABLE,
            'categories' => $categories,
        ];

        // Load attribute and group for products with selected category
        try {
            $category = VSArray::last($categories);
            $modelAttribute = VSModel::load('Attribute');
            $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
            $attributeGroups = $modelAttributeGroup->getByCategory($category);

            $vars['attributeSets'] = $attributeGroups;

            if(count($attributeGroups) == 1) {
                $attributeGroup = VSArray::first($attributeGroups);
                $vars['attributes'] = $modelAttribute->getByGroupId($attributeGroup->getId());
            }
        } catch (VSException $e) {}

        // View setting
        $this->view->setTitle($this->lang->t('product_add_title', 'Thêm sản phẩm'));
        $this->view->removeNavByIndex(1);
        $this->view->addNav($this->lang->t('product_nav_mine', 'Sản phẩm của tôi'), 'product/mine');

        $this->view->render('Marketplace/Product/form', $vars);
    }

    public function selectCategory(): void
    {
        $categoryId = $this->request->vs(3);
        $modelCategory = VSModel::load('Category');
        $category = null;
        if (!empty($categoryId)) {
            try {
                $category = $modelCategory->getItem($categoryId);
            } catch (VSException $e) {
                VSAlert::setError(
                    $this->lang->t('marketplace_select_category_not_found', 'Không tìm thấy danh mục mà bạn yêu cầu')
                );

                VSRedirect::to('marketplace/product/selectcategory');
            }

            $categories = $modelCategory->getChildren($categoryId);
        } else {
            $categories = $modelCategory->getTopLevelOfModule('Product');
        }

        $this->view->render('Marketplace/Product/add.selectcategory', [
            'categories' => $categories,
            'selectedCategory' => $category,
        ]);
    }

    /**
     * Display product search result pages.
     *
     * @return void
     */
    public function search(): void
    {
        $params = VSArray::removeEmpty(VSArray::removeKeys($this->request->get(), ['vs', 'page']));
        $title = '';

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

        $this->view->render('Marketplace/Product/add.search.result', [
            'products' => $products,
            'keyword' => $title,
            'totalRows' => $totalRows,
            'tags' => $tags,
        ]);
    }

    /**
     * Perform searching product to start selling product.
     * This one just parse parameters and redirect to GET action to render search result pages.
     *
     * @return void
     */
    public function postSearch(): void
    {
        // Remove empty value
        $params = VSArray::removeEmpty($this->request->post(), true);
        VSRedirect::to('marketplace/product/search?' . VSURL::serialize($params));
    }

    /**
     * Just display simple search form. Creating product first step.
     *
     * @return void
     */
    public function add(): void
    {
        $modelCategory = VSModel::load('Category');
        $categories = $modelCategory->getTopLevelOfModule('Product');

        $this->view->render('Marketplace/Product/add.search.form', [
            'categories' => $categories,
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

    public function __construct(VSControllerPublic $controller)
    {
        $this->view = $controller->view;
        $this->model = VSModel::load($controller->model, 'Product');
        $this->request = $controller->request;
        $this->lang = $controller->lang;
        $this->validate = $controller->validate;
    }
    public function selectList(){
        $user = VSUserLoginHandler::check();
        $profile = VSSeller::checkProfile($user);
        $dataFilter               = $this->request->get();
        $dataFilter['ignore_ids'] = $this->request->get('i_ids');
        $limit = $this->request->get('limit');
        if (empty(intval($limit))) {
            $limit = VSSetting::s('marketplace_product_limit', 20);
        }
        $products = $this->model->getBySeller($profile, [
            'limit' => $limit,
            'ignore_ids' =>$dataFilter['ignore_ids']
        ]);
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        $this->view->render('Marketplace/Product/select.list',['products'=>$products]);
    }
    public function postSelectList()
    {
        VSJson::process(function() {
            $itemIds = $this->request->post('chkId');
            $items   = $this->model->getByIds($itemIds);

            $customTemplate = $this->request->post('template');
            if (empty($customTemplate)) {
                $template = 'Marketplace/Product/list.relate';
            } else {
                $template = $customTemplate;
            }

            VSFileHandler::requestFeatured('Product', VSArray::keys($items));

            $result['html'] = $this->view->render($template, [
                'items' => $items
            ], false);

            return $result;
        });
    }
    public function postDeleteRelated()
    {
        VSJson::process(function() {
            $objectId   = $this->request->post('object_id');
            $objectType = $this->request->post('object_type');
            $relatedId  = $this->request->post('product_id');


            $this->model->deleteRelated($objectType, $objectId, [$relatedId]);
            $result['message'] = $this->lang->t('product_delete_related_success', 'Xoá sản phẩm liên quan thành công!');
            return $result;
        });
    }
    
}
