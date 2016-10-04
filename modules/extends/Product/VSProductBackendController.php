<?php
/**
 * Class VSProductBackendController
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 */

require_once __DIR__ . DS . "Type" . DS . "VSLoader" . PHP_EXT;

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
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelFile     = VSFile::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý Sản phẩm'), $link);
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
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));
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

    public function changeAttributeSet()
    {
        $this->__addInitAttribute();

        $this->view->render('Attribute/list', array(
            'callByAjax' => 1,
        ));
    }

    private function __addInitAttribute()
    {
        if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 1)) {
            $attributeModel      = VSModel::getInstance()->load('Attribute');
            $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
            $groupSelected       = VSRequest::get('set');

            $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));

            if ($groupSelected) {
                try {
                    $groupSelected = $attributeGroupModel->getItem($groupSelected);

                    $this->view->addGlobal('attributeGroupSelected', $groupSelected->getId());
                    $this->view->addGlobal('listAttributes', $attributeModel->getByGroupId($groupSelected->getId()));
                    $this->view->addGlobal('listAttributeTypes', $attributeModel->getListTypes());
                } catch (VSException $e) {
                    VSDebug::logError($e->message());
                }
            }
        }
    }

    public function duplicate()
    {
        $id      = $this->request->vs(2);
        $product = $this->model->getItem($id);

        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        $this->__editInitAttribute($product);
        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $groupSelected       = $attributeGroupModel->getByObject($this, $product->getId());

        if ($groupSelected instanceof VSEntity) {
            $this->view->addGlobal('selectedGroupId', $groupSelected->getId());
        }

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
        ), $id);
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

        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        $this->view->addNav($this->lang->t('products_create_title', 'Tạo Sản phẩm mới'));
        // $this->view->addGlobal('showFileResponsive', 1);
        $this->view->renderWithFile('Product/form', array(
            'categories'  => $categories,
            'productType' => $productTypeValue,
            'hasWeight'   => $hasWeight,
        ));
    }

    private function __editInitAttribute($product)
    {
        if (VSModule::checkInstall('Attribute')) {
            $attributeModel      = VSModel::getInstance()->load('Attribute');
            $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
            $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

            if ($groupSelected = $attributeGroupModel->getByObject($this, $product->getId())) {
                $this->view->addGlobal('groupSelected', $groupSelected);
                $this->view->addGlobal('attributes', $attributeModel->getByGroupId($groupSelected->getId()));
                $this->view->addGlobal('types', $attributeModel->getListTypes());
                $this->view->addGlobal('listAttributeValues', $attributeModel->getValuesByObject($this, $product->getId()));
                $this->view->addGlobal('listAttributeItems', $attributeItemModel->getIdsByObject($this, $product->getId()));
                $this->view->addGlobal('listAttributeItemValues', $attributeItemModel->getValuesByObject($this, $product->getId()));
            } else {
                $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));
            }
        }
    }

    public function edit()
    {
        $product    = $this->__checkEditId();
        $categories = $this->categoryModel->getModuleCategories($this->request->vs(0));

        $this->__editInitAttribute($product);

        if (VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
            $this->view->addGlobal('listProductsLink', $this->model->getProductsLink($product->getId()));
        }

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

    private function __saveAttribute($productId)
    {
        // No need any other process if Attribute module is not installed
        if (!VSModule::checkInstall('Attribute')) {
            return;
        }

        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        // If product already has group, get it
        $groupSelected = $attributeGroupModel->getByObject($this, $productId);

        // If not & there is group id posted, add it
        if (!$groupSelected) {
            $groupPosted = intval($this->request->post('attribute_group_select'));
            if (!empty($groupPosted)) {
                $groupSelected = $attributeGroupModel->addObject($this, $productId, $groupPosted);
            } else {
                return;
            }
            // No need to do anything if no group posted as well
        }

        $listAttributes = $attributeModel->getByGroupId($groupSelected->getId());
        $listValues     = array();
        $listItems      = array();
        $listItemValues = array();

        foreach ($listAttributes as $attr) {
            $postAttr = $this->request->post("attribute_{$attr->getId()}");

            if (empty($postAttr)) {
                continue;
            }

            if (!is_array($postAttr)) {
                $listValues[$attr->getId()] = VSValidate::filterHTML($postAttr);
            }

            if (!empty($postAttr) && is_array($postAttr)) {
                $listItems = array_merge($listItems, $postAttr);
            }

            foreach ($attr->getListItems() as $item) {
                $listItemValues[$item->getId()] = VSRequest::post("attribute_item_{$item->getId()}");
            }
        }

        if (!empty($listValues)) {
            $attributeModel->addValuesObject($this, $productId, $listValues);
        }

        $attributeItemModel->addDataObject($this, $productId, $listItems, $listItemValues);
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
        $listFileIds = $this->request->post('hd_file_product_ids');
        $listFiles   = $this->modelFile->getByListIds($listFileIds);
        $categories  = $this->categoryModel->getModuleCategories($this->request->vs(0));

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
            'products_slug'  => 'required',
        ), false);

        if ($product) {
            $this->view->addNav($this->lang->t('product_edit_title', 'Cập nhật sản phẩm'));
        } else {
            $this->view->addNav($this->lang->t('product_create_title', 'Tạo sản phẩm mới'));
        }

        if ($data === false) {
            if ($product) {
                $this->__editInitAttribute();
            } else {
                $this->__addInitAttribute();
            }

            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Product/form', array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'listFiles'  => $listFiles,
            ));
            return;
        }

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
            } else {
                $productId = $this->model->add($data);
            }

            // $this->__saveAttribute($productId);
        } catch (VSException $e) {
            if ($product) {
                $this->__editInitAttribute();
            } else {
                $this->__addInitAttribute();
            }

            $this->setErrors($e->message());
            $this->view->renderWithFile('Product/form', array(
                'product'    => $this->model->getEntity($this->request->post()),
                'categories' => $categories,
                'listFiles'  => $listFiles,
            ));
            return;
        }

        if ($product) {
            $this->setMessage($this->lang->t('products_edit_success', "Sửa sản phẩm thành công!"));
        } else {
            $this->setMessage($this->lang->t('products_add_success', "Thêm Sản phẩm mới thành công!"));
        }

        if (!$product && $productId) {
            try {
                $this->modelFile->addData($listFileIds, 'Product', $productId);
            } catch (VSException $e) {
                VSDebug::logError($e->message());

                $this->setErrors(sprintf($this->lang->t('products_add_file_image_error', 'Thêm file hình vào sản phẩm #%d không thành công'), $productId));
            }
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
            $path = "/" . VSProductType::getType($data['products_type'])[0];
        } elseif ($submitType == 'review') {
            $path = "/edit/" . $productId;
        }

        VSRedirect::to(VSRequest::vs(0) . $path . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
    }

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item = $this->model->getItem($id);
            $this->model->remove($id);
            $msg = sprintf($this->lang->t('products_delete_success', "Sản phẩm %s (#%d) đã được xoá thành công!"), $item->getTitle(), $id);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('product');
    }

    /*public function searchAdvanced()
    {
    $kw   = $this->request->get('kw');
    $data = array();

    try {
    $listProducts = $this->model->searchAdvanced($kw, true);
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

    echo json_encode($data);
    }*/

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
        $categories     = $this->categoryModel->getModuleCategories($this->request->vs(0));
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
