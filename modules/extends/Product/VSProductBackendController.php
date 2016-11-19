<?php
/**
 * Class VSProductBackendController
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 */

class VSProductBackendController extends VSControllerBackend
{
    private static $__instance = null;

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
        $this->modelCategory = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelFile     = VSFile::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý Sản phẩm'), $link);
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        $itemIds  = $this->request->post('chkId');
        $items    = $this->model->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if(empty($customTemplate)) $template = 'Product/list.products';
        else $template = $customTemplate;

        $productImgs = $this->modelFile->getRepresentative('product', array_keys($items));
        // $optionId = $this->request->post('option_id');
        // $addType  = $this->request->post('add_type');

        // Add items to saved option
        // if ($addType == 'edit') {
        //     $optionItemModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOptionItem');
        //     $itemIds         = $optionItemModel->addByProducts($optionId, $items);
        //     $items           = $optionItemModel->getByIds($itemIds);
        // }

        $this->view->render($template, array(
            'items'    => $items,
            'productImgs' => $productImgs,
            'ajax'     => true,
        ));
    }

    public function selectList() {
        $containerId = $this->request->get('containerId');
        $dataFilter = array();
        // // Adding type
        // $addType = $this->request->vs(2);
        // // Option id
        // $optionId = $this->request->vs(3);
        // if ($addType == 'new') {
        //     $dataFilter['ignore_ids'] = $this->request->get('option_item_' . $optionId);
        // } else {
        //     $dataFilter['ignore_ids'] = $this->request->get('option_item_saved_' . $optionId);
        // }

        try {
            $products = $this->model->getAll($dataFilter);
            $categories = $this->modelCategory->getModuleCategories('Product');
            // Get parameters for pagination
            $getParams = VSArray::removeKeys($this->request->get(),array('vs'));
            $paramString = VSUrl::parametersToString($getParams);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->render('Product/list.select',array(
            'products'  => $products,
            'paging'    => $this->model->getPagingElements(),
            'paramString' => $paramString,
            'productImgs' => $this->modelFile->getRepresentative('product', array_keys($products)),
            'containerId' => $containerId,
            'categories' => $categories,
            // 'optionId'  => $optionId,
            // 'addType'   => $addType,
        ));
    }

    public function postAddOptionItem()
    {
        $responseData = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $optionItemModel = VSModel::getInstance()->load($this->model, 'Option/OptionItem');
            $data            = array(
                'product_option_items_option_id'  => intval($this->request->post('optionId')),
                'product_option_items_price'      => VSString::cleanNumericInput($this->request->post('price')),
                'product_option_items_price_type' => intval($this->request->post('priceType')),
                'product_option_items_sku'        => $this->request->post('sku'),
                'product_option_items_order'      => $this->request->post('order'),
            );
            $itemId                  = $optionItemModel->addItemWithoutValue($data);
            $responseData['message'] = $this->lang->t('product_add_option_item_success', "Thêm thuộc tính mới cho tuỳ chọn thành công!");
            $responseData['itemId']  = $itemId;
        } catch (VSException $e) {
            $responseData['result']  = false;
            $responseData['message'] = $e->message();
        }

        VSJson::response($responseData);
    }

    public function deleteOptionItem()
    {
        $itemId = $this->request->get('itemid');
        $data   = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $optionItemModel = VSModel::getInstance()->load($this->model, 'Option/OptionItem');
            $optionItemModel->remove($itemId);
            $data['message'] = $this->lang->t('product_delete_product_option_item_success', 'Xoá phần tử tuỳ chọn thành công!');
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    public function deleteBundleOptionItem()
    {
        $itemId = $this->request->get('itemid');
        $data   = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $optionItemModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOptionItem');
            $item            = $optionItemModel->getItem($itemId);
            $product         = $this->model->getItem($item->getProductId());
            $optionItemModel->remove($itemId);
            $data['message'] = $this->lang->t('product_delete_option_item_success', 'Xoá sản phẩm thành công: ') . $product->getTitle();
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    public function deleteOption()
    {
        $optionId = $this->request->get('optionid');
        $data     = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $optionModel = VSModel::getInstance()->load($this->model, 'Option/');
            $option      = $optionModel->getItem($optionId);
            $optionModel->remove($optionId);
            $data['message'] = $this->lang->t('product_delete_option_success', 'Xoá tuỳ chọn thành công: ') . $option->getTitle();
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    public function deleteBundleOption()
    {
        $optionId = $this->request->get('optionid');
        $data     = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $optionModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOption');
            $option      = $optionModel->getItem($optionId);
            $optionModel->remove($optionId);
            $data['message'] = $this->lang->t('product_delete_option_success', 'Xoá tuỳ chọn thành công: ') . $option->getTitle();
        } catch (VSException $e) {
            $data['result']  = false;
            $data['message'] = $e->message();
        }

        VSJson::response($data);
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postBundle()
    {
        $itemIds  = $this->request->post('chkId');
        $items    = $this->model->getByIds($itemIds);
        $optionId = $this->request->post('option_id');
        $addType  = $this->request->post('add_type');

        // Add items to saved option
        if ($addType == 'edit') {
            $optionItemModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOptionItem');
            $itemIds         = $optionItemModel->addByProducts($optionId, $items);
            $items           = $optionItemModel->getByIds($itemIds);
        }

        $this->view->render('Product/bundle.option', array(
            'items'    => $items,
            'optionId' => $optionId,
            'ajax'     => true,
            'addType'  => $addType,
        ));
    }

    public function deleteRelated()
    {
        $productId = $this->request->vs(2);
        $relatedId = $this->request->get('itemid');
        $response  = array('result' => true, 'message' => '');

        try {
            $this->model->deleteRelated('Product', $productId, array($relatedId));
            $response['message'] = $this->lang->t('product_delete_related_success', "Xoá sản phẩm liên quan thành công!");
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }

    public function postRelated()
    {
        $itemIds   = $this->request->post('chkId');
        $items     = $this->model->getByIds($itemIds);
        $addType   = $this->request->post('addType');
        $productId = $this->request->post('productId');

        // Add related products to saved product
        if ($addType == 'edit') {
            $this->model->addToObjects($this, $productId, $itemIds);
        }

        $listFiles = $this->modelFile->getRepresentative('product', array_keys($items));

        $this->view->render('Product/related.items', array(
            'items'        => $items,
            'relatedFiles' => $listFiles,
            'ajax'         => true,
            'addType'      => $addType,
        ));
    }

    public function related()
    {
        // Adding type
        $addType                  = $this->request->vs(2);
        $dataFilter['ignore_ids'] = $this->request->get('related_product_ids');

        $productId = 0;
        if ($productId = intval($this->request->vs(3))) {
            $dataFilter['ignore_ids'][] = $productId;
        }

        try {
            $products = $this->model->getAll($dataFilter);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->make(array(
            'products'  => $products,
            'paging'    => $this->model->getPagingElements(),
            'listFiles' => $this->modelFile->getRepresentative('product', array_keys($products)),
            'productId' => $productId,
            'addType'   => $addType,
        ));
    }

    public function bundle()
    {
        // Adding type
        $addType = $this->request->vs(2);
        // Product types filter
        $dataFilter['type'] = array(VSProductType::SIMPLE, VSProductType::VIRTUAL);
        // Option id
        $optionId = $this->request->vs(3);
        if ($addType == 'new') {
            $dataFilter['ignore_ids'] = $this->request->get('option_item_' . $optionId);
        } else {
            $dataFilter['ignore_ids'] = $this->request->get('option_item_saved_' . $optionId);
        }

        try {
            $products = $this->model->getAll($dataFilter);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->make(array(
            'products'  => $products,
            'paging'    => $this->model->getPagingElements(),
            'listFiles' => $this->modelFile->getRepresentative('product', array_keys($products)),
            'optionId'  => $optionId,
            'addType'   => $addType,
        ));
    }

    /**
     * Check edit id
     * @return VSProductEntity product entity of edit id
     */
    private function __checkEditId()
    {
        $id = intval($this->request->vs(2));

        if (empty($id)) {
            return false;
        }

        try {
            $product = $this->model->getItem($id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('product');
        }

        return $product;
    }

    public function index()
    {
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
        $dataFilter = array(
            'sort'     => $this->request->get('sort'),
            'order'    => $this->request->get('order'),
            'category' => $this->request->get('category'),
        );

        try {
            $list = $this->model->getAll($dataFilter);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $list = array();
        }

        $this->view->renderWithFile('Product/index', array(
            'list'       => $list,
            'categories' => $categories,
            'paging'     => $this->model->getPagingElements(),
            'listFiles'  => $this->modelFile->getRepresentative('product', array_keys($list)),
        ));
    }

    private function __attributeInit() {
        if(!VSModule::checkInstall('Attribute')) return false;
        if(!VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 1)) return false;

        return true;
    }

    private function __addInitAttribute()
    {
        if($this->__attributeInit() === false) return;

        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');

        // In case the add form submited
        $data = $this->request->post();
        $groupSelectedId       = empty($data['attribute_group_select'])?0:$data['attribute_group_select'];

        $attributeGroups = $attributeGroupModel->getByModule($this->request->vs(0));
        $this->view->addGlobal('attributeSets', $attributeGroups);

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes = $attributeModel->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_'.$attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                $this->setErrors($e->message());
            }
        }
    }

    private function __duplicateInitAttribute($product = null)
    {
        if($this->__attributeInit() === false) return;

        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));
        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($product)) {
            $attributeGroup->setObject($product);
            $this->view->addGlobal('attributeGroupSelected', $attributeGroup->getId());
            $this->view->addGlobal('attributes', $attributeModel->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $attributeModel->getTypes());
            $this->view->addGlobal('attributeValues', $attributeModel->getObjectValues($product));
            // ddd("go here");
            // $this->view->addGlobal('listAttributeItems', $attributeItemModel->getIdsByObject($this, $product->getId()));
            // $this->view->addGlobal('listAttributeItemValues', $attributeItemModel->getValuesByObject($this, $product->getId()));
            return;
        }
    }

    public function duplicate()
    {
        $id      = $this->request->vs(2);
        $product = $this->model->getItem($id);

        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->__duplicateInitAttribute($product);

        if (VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
            $this->view->addGlobal('listProductsLink', $this->model->getProductsLink($product->getId()));
        }

        $listFiles = $this->modelFile->getDataByListIds('product', $product->getId());

        $productIds   = array_keys($product->getRelatedProducts());
        $relatedFiles = $this->modelFile->getRepresentative('product', $productIds);

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));
        // Reset some data
        $product->setId('');
        $product->setSlug(VSPath::getInstance()->doSlug($product->getSlug()));

        $this->view->renderWithFile('Product/form', array(
            'categories'      => $categories,
            'product'         => $product,
            'listFiles'       => $listFiles,
            'relatedFiles'    => $relatedFiles,
            'hasWeight'       => $product->hasWeight(),
            'productType'     => $product->getType(),
            'optionInputType' => VSProductOptionInputType::getInstance(),
            'addType'         => 'new'
        ));
    }

    /**
     * Add a product form.
     */
    public function add()
    {
        // Identify product type
        $productType = VSRequest::vs(2);
        if (empty($productType)) {
            $productType = VSProductType::TYPE[VSProductType::SIMPLE][0];
        }

        $productTypeValue = constant('VSProductType::' . VSString::toUpper($productType));

        $hasWeight = 0;
        if ($productType == VSProductType::TYPE[VSProductType::SIMPLE][0] || $productType == VSProductType::TYPE[VSProductType::CONFIGURABLE][0]) {
            $hasWeight = 1;
        }

        $this->__addInitAttribute();

        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->view->addNav($this->lang->t('product_create_title', 'Tạo Sản phẩm mới'));
        // $this->view->addGlobal('showFileResponsive', 1);
        $this->view->renderWithFile('Product/form', array(
            'categories'  => $categories,
            'productType' => $productTypeValue,
            'hasWeight'   => $hasWeight,
        ));
    }

    private function __editInitAttribute($product = null)
    {
        if($this->__attributeInit() === false) return;

        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($product)) {
            $attributeGroup->setObject($product);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $attributeModel->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $attributeModel->getTypes());
            $this->view->addGlobal('attributeValues', $attributeModel->getObjectValues($product));
            // ddd("go here");
            // $this->view->addGlobal('listAttributeItems', $attributeItemModel->getIdsByObject($this, $product->getId()));
            // $this->view->addGlobal('listAttributeItemValues', $attributeItemModel->getValuesByObject($this, $product->getId()));
            return;
        }

        // Group haven't been selected on adding action
        // In case the add form submited
        $data = $this->request->post();
        $groupSelectedId       = isset($data['attribute_group_select'])?$data['attribute_group_select']:0;

        $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes = $attributeModel->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_'.$attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $attributeModel->getTypes());
            } catch (VSException $e) {
                VSDebug::logError($e->message());
            }
        }
    }

    public function edit()
    {
        $product    = $this->__checkEditId();
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->__editInitAttribute($product);

        $listFiles = $this->modelFile->getDataByListIds('product', $product->getId());

        $productIds   = array_keys($product->getRelatedProducts());
        $relatedFiles = $this->modelFile->getRepresentative('product', $productIds);

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));

        $this->view->renderWithFile('Product/form', array(
            'categories'      => $categories,
            'product'         => $product,
            'listFiles'       => $listFiles,
            'relatedFiles'    => $relatedFiles,
            'hasWeight'       => $product->hasWeight(),
            'productType'     => $product->getType(),
            'optionInputType' => VSProductOptionInputType::getInstance(),
        ), $product->getId());
    }

    public function postUpdateBundleItemOrder()
    {
        $optionItemModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOptionItem');

        $id    = $this->request->post('id');
        $order = $this->request->post('order');

        try {
            $optionItemModel->updateOrder($id, $order);
            VSJson::response(array('status' => 'success'));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function postUpdateOptionItemValue()
    {
        $optionItemModel = VSModel::getInstance()->load($this->model, 'Option/OptionItem');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');
        $type  = $this->request->post('type');

        try {
            $newValue = $optionItemModel->updateValue($id, $type, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function postUpdateOptionItem()
    {
        $optionItemModel = VSModel::getInstance()->load($this->model, 'Option/OptionItem');

        $id       = $this->request->post('pk');
        $name     = $this->request->post('name');
        $value    = $this->request->post('value');
        $dataType = $this->request->post('type');

        if ($dataType == 'numeric') {
            $value = VSString::cleanNumericInput($value);
        }

        try {
            $newValue = $optionItemModel->updateField($id, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function postUpdateBundleOptionItem()
    {
        $optionItemModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOptionItem');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $optionItemModel->updateField($id, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function postUpdateOptionField()
    {
        $optionModel = VSModel::getInstance()->load($this->model, 'Option/');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $optionModel->updateField($id, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function postUpdateBundleOptionField()
    {
        $optionModel = VSModel::getInstance()->load($this->model, 'Bundle/BundleOption');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $optionModel->updateField($id, $name, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array(
                'msg'    => $e->message(),
                'status' => 'error',
            ));
        }
    }

    public function postSave()
    {
        $product     = $this->__checkEditId();
        $fileIds = $this->request->post('hd_file_product_ids');
        $files   = $this->modelFile->getByListIds($fileIds);
        $categories  = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->validate->filterRules(array(
            'products_title'            => 'sanitize_string',
            'products_sku'              => 'sanitize_string',
            'products_intro'            => 'sanitize_string',
            'products_slug'             => 'sanitize_string',
            'products_title_tag'        => 'sanitize_string',
            'products_meta_keyword'     => 'sanitize_string',
            'products_meta_description' => 'sanitize_string',
            'products_status'           => 'sanitize_numbers',
        ));

        $data = $this->validate->run($this->request->post(), array(
            'products_title' => 'required',
            'products_sku' => 'required',
            'products_slug'  => 'required',
            // 'products_title_tag'  => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                // Make clean decimal input number
                $data['products_price']         = VSString::cleanNumericInput($data['products_price']);
                $data['products_special_price'] = VSString::cleanNumericInput($data['products_special_price']);
                $data['products_weight']        = isset($data['products_weight'])?VSString::cleanNumericInput($data['products_weight']):0;
                $data['products_quantity']      = VSString::cleanNumericInput($data['products_quantity']);

                // Converting date
                $data['products_new_from']     = VSDatetime::parseInputDate($data['products_new_from']);
                $data['products_new_to']       = VSDatetime::parseInputDate($data['products_new_to']);
                $data['products_special_from'] = VSDatetime::parseInputDate($data['products_special_from']);
                $data['products_special_to']   = VSDatetime::parseInputDate($data['products_special_to']);

                if ($product) {
                    $productId = $product->getId();
                    $this->model->edit($productId, $data);
                    $this->setMessage($this->lang->t('products_edit_success', "Sửa sản phẩm thành công!"));
                } else {
                    $productId = $this->model->add($data);
                    $this->modelFile->addData($fileIds, 'product', $productId);
                    $this->setMessage($this->lang->t('products_add_success', "Thêm Sản phẩm mới thành công!"));
                }
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            if ($product) {
                $this->__editInitAttribute();
                $this->view->addNav($this->lang->t('product_edit_title', 'Cập nhật sản phẩm'));
            } else {
                $this->__addInitAttribute();
                $this->view->addNav($this->lang->t('product_create_title', 'Tạo sản phẩm mới'));
            }

            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Product/form', array(
                'product'    => $this->model->parseEntity($this->request->post()),
                'categories' => $categories,
                'listFiles'  => $listFiles,
            ));
            return;
        }

        if (VSRequest::get('back')) {
            VSRedirect::to(VSRequest::get('back') . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        }

        // Identify submit routing
        $submitType = $this->request->post('submit');
        $path       = "";
        if ($submitType == 'duplicate') {
            $path = "/" . $submitType . "/" . $productId;
        } elseif ($submitType == 'add') {
            $path = "/add/" . VSProductType::getType($data['products_type']);
        } elseif ($submitType == 'review') {
            $path = "/edit/" . $productId;
        }

        VSRedirect::to(VSRequest::vs(0) . $path . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
    }

    public function postSearch()
    {
        $kw       = $this->request->post('kw');
        $cate     = $this->request->post('cate');
        $property = $this->request->post('property');

        VSSession::set('product_search_keyword', $kw);
        VSSession::set('product_search_cate', $cate);
        VSSession::set('product_search_property', $property);

        VSRedirect::to(VSRequest::vs(0) . '/searching');
    }

    public function searching()
    {
        $categories     = $this->modelCategory->getModuleCategories($this->request->vs(0));
        $searchKw       = VSSession::get('product_search_keyword');
        $searchCate     = VSSession::get('product_search_cate');
        $searchProperty = VSSession::get('product_search_property');
        $data           = array('total' => 0, 'list' => array());

        try {
            $data = $this->model->searchAdvanced($searchKw, $searchCate, $searchProperty);

            if ($data['total']) {
                $this->setMessage(sprintf($this->lang->t('product_search_success', 'Tìm được %d sản phẩm.'), $data['total']));
            } else {
                $this->setMessage($this->lang->t('product_find_not_found', 'Không có sản phẩm nào phù hợp với yêu cầu tìm kiếm.'));
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $paging = $this->model->getPagingElements();

        $this->view->renderWithFile('Product/index', array(
            'list'           => $data['list'],
            'categories'     => $categories,
            'paging'         => $paging,
            'searchKeyword'  => $searchKw,
            'searchCate'     => $searchCate,
            'searchProperty' => $searchProperty,
            'listFiles'      => $this->modelFile->getRepresentative('product', array_keys($data['list'])),
        ));
    }

    /**
     * apply for ajax call
     * @return json array of products include id, title and image
     */
    public function searchByTitle()
    {
        $kw   = $this->request->get('kw');
        $data = array();

        try {
            $listProducts = $this->model->searchAdvanced($kw, '', '', true);
        } catch (VSException $e) {
            $data['error'] = $e->message();
        }

        if (isset($listProducts['list']) && !empty($listProducts['list'])) {
            $listFiles = VSFile::getInstance()->getRepresentative('product', array_keys($listProducts['list']));

            foreach ($listProducts['list'] as $k => $v) {
                $tmp = array(
                    'id'    => $v->getId(),
                    'title' => $v->getTitle(),
                );

                if (isset($listFiles[$k])) {
                    if ($listFiles[$k]->getImageUrl()) {
                        $tmp['image'] = $listFiles[$k]->getImageThumbUrl(60, 60);
                    }
                }

                $data[] = $tmp;
            }
        }

        VSJson::response($data);
    }
}
