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
     * First action for creating configurion of product.
     */
    private function __configurableCreate()
    {
        $isAttributeInstalled = false;
        $title                = $this->request->get('title');
        $sku                  = $this->request->get('sku');

        $attributeGroups = array();
        if (VSModule::checkInstall("Attribute")) {
            $isAttributeInstalled = true;
            // Get attribute group
            $modelAttribute      = VSModel::getInstance()->load('Attribute');
            $attributeGroupModel = VSModel::getInstance()->load($modelAttribute, 'AttributeGroup');
            $attributeGroups     = $attributeGroupModel->getByModule($this->request->vs(0));
        }

        $this->view->render('product/configurable', array(
            'isAttributeInstalled' => $isAttributeInstalled,
            'productTitle'         => $title,
            'productSku'           => $sku,
            'attributeGroups'      => $attributeGroups,
        ));
    }

    /**
     * Get list of attributes with selected group id.
     */
    private function __configurableGetAttribute()
    {
        $groupId = $this->request->get('groupId');

        $modelAttribute = VSModel::getInstance()->load('Attribute');

        $filters = array(
            'load_item' => false,
            'types'     => VSAttributeType::HAS_ITEM,
        );

        $attributes = $modelAttribute->getByGroupId($groupId, $filters);
        $this->view->render('Product/configurable.attributes', array(
            'attributes' => $attributes,
        ));
    }

    private function __configurableGetAttributeItem()
    {
        $attributeId        = $this->request->get('attributeId');
        $modelAttribute     = VSModel::getInstance()->load('Attribute');
        $modelAttributeItem = VSModel::getInstance()->load($modelAttribute, "Item");

        try {
            $attribute      = $modelAttribute->getItem($attributeId);
            $attributeItems = $modelAttributeItem->getByAttributeId($attributeId);
        } catch (VSException $e) {
            $attribute      = null;
            $attributeItems = array();
        }

        $this->view->render('Product/configurable.attribute.items', array(
            'attribute'      => $attribute,
            'attributeItems' => $attributeItems,
        ));
    }

    /**
     * Build configurable products from selected attributes and attributes' values.
     * This function will build data recursively.
     * @param  array  $postData
     * @param VSAttributeGroupEntity $attributeGroup
     * @param array $attributeItems - List of VSAttributeItemEntity.
     * @return array - Built data
     */
    private function __configurableBuildProducts(&$postData = array(), $attributeGroup = null, $attributeItems = array())
    {
        $attributeId = VSArray::shift($postData['attributes']);

        $title      = "";
        $sku        = "";
        $data       = array();
        $returnData = array();
        if (empty($postData['attributes'])) {
            $title = $postData['product_title'];
            $sku   = $postData['product_sku'];

            foreach ($postData['attribute_' . $attributeId] as $attributeItemId) {
                $returnData[] = array(
                    'title'                     => $title . ": " . $attributeItems[$attributeItemId]->getTitle(),
                    'sku'                       => $sku . "-" . $attributeItems[$attributeItemId]->getId(),
                    'attribute_' . $attributeId => $attributeItemId,
                );
            }

            return $returnData;
        }

        $data = $this->__configurableBuildProducts($postData, $attributeGroup, $attributeItems);
        foreach ($postData['attribute_' . $attributeId] as $attributeItemId) {
            foreach ($data as $row) {
                if (!empty($row['title'])) {
                    $title = $row['title'];
                    unset($row['title']);
                }
                if (!empty($row['sku'])) {
                    $sku = $row['sku'];
                    unset($row['sku']);
                }

                $loopData                              = array();
                $loopData['title']                     = $title . "-" . $attributeItems[$attributeItemId]->getTitle();
                $loopData['sku']                       = $sku . $attributeItems[$attributeItemId]->getId();
                $loopData['attribute_' . $attributeId] = $attributeItemId;
                $loopData                              = VSArray::merge($loopData, $row);

                $returnData[] = $loopData;
            }
        }

        return $returnData;
    }

    private function __configurableReview()
    {
        $postData = $this->request->post();

        $modelAttribute      = VSModel::getInstance()->load("Attribute");
        $modelAttributeGroup = VSModel::getInstance()->load($modelAttribute, "Group");
        $modelAttributeItem  = VSModel::getInstance()->load($modelAttribute, "Item");

        $attributeGroup = $modelAttributeGroup->getItem($postData['attribute_group']);
        $attributes     = $modelAttribute->getByIds($postData['attributes']);

        $attributeItemIds = array();
        foreach ($postData['attributes'] as $attributeId) {
            if (!isset($postData['attribute_' . $attributeId])) {
                continue;
            }

            $attributeItemIds = VSArray::merge($attributeItemIds, $postData['attribute_' . $attributeId]);
        }

        $attributeItems = $modelAttributeItem->getByIds($attributeItemIds);

        $productData = $this->__configurableBuildProducts($postData, $attributeGroup, $attributeItems);

        $this->view->render('Product/configurable.review', array(
            'productData'    => $productData,
            'attributeGroup' => $attributeGroup,
            'attributes'     => $attributes,
            'attributeItems' => $attributeItems,
        ));
    }

    private function __configurableCreateProducts()
    {
        $data = $this->request->post();
        $attributeGroupId = $data['attribute_group_id'];

        try {
            $productIds = array();
            foreach($data['products'] as $productData) {
                $productData['slug'] = VSPath::getInstance()->doSlug($productData['title']);
                $productData['attribute_group_select'] = $attributeGroupId;
                $productData['type'] = VSProductType::SIMPLE;
                $productData['visibility'] = VSProductVisibility::NOT_INDIVIDUALLY;
                $productData['status'] = 1;
                $productData['has_weight'] = 1;

                $productIds[] = $this->model->add($productData);
            }

            $modelAttribute = VSModel::getInstance()->load("Attribute");
            $attributes = $modelAttribute->getByIds($data['attributes']);

            $products = $this->model->getByIds($productIds);
            if(!empty($products)) {
                $modelAttribute->loadForObjects($products);
            }

            $this->view->render('Product/configurable.products',array(
                'configurableProducts' => $products,
                'configurableAttributes' => $attributes
            ));
        }
        catch(VSException $e) {

        }
    }

    public function configurable()
    {
        $action = $this->request->vs(2);
        switch ($action) {
            case 'createproduct':
                $this->__configurableCreateProducts();
                break;
            case 'review':
                $this->__configurableReview();
                break;
            case 'attribute':
                $this->__configurableGetAttributeItem();
                break;
            case 'attributegroup':
                $this->__configurableGetAttribute();
                break;
            default:
                $this->__configurableCreate();
                break;
        }
    }

    /**
     * Just for catching post method.
     */
    public function postConfigurable()
    {
        $this->configurable();
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        $itemIds = $this->request->post('chkId');
        $items   = $this->model->getByIds($itemIds);

        $customTemplate = $this->request->post('template');
        if (empty($customTemplate)) {
            $template = 'Product/list.products';
        } else {
            $template = $customTemplate;
        }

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
            'items'       => $items,
            'productImgs' => $productImgs,
            'ajax'        => true,
        ));
    }

    /**
     * Listing products action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('containerId');

        $dataFilter               = $this->request->get();
        $dataFilter['ignore_ids'] = $this->request->get('ignore_product_ids');

        try {
            $products   = $this->model->getAll($dataFilter);
            $categories = $this->modelCategory->getModuleCategories('Product');
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->render('Product/list.select', array(
            'products'    => $products,
            'productImgs' => $this->modelFile->getRepresentative('product', array_keys($products)),
            'containerId' => $containerId,
            'categories'  => $categories,
            'filters'     => $dataFilter,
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
        $objectId   = $this->request->vs(2);
        $objectType = $this->request->get('type');
        $relatedId  = $this->request->get('item_id');

        $response = array('result' => true, 'message' => '');

        try {
            $this->model->deleteRelated($objectType, $objectId, array($relatedId));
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
            $this->model->addToObject($this, $productId, $itemIds);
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
        $dataFilter = $this->request->get();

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

    private function __attributeInit()
    {
        if (!VSModule::checkInstall('Attribute')) {
            return false;
        }

        if (!VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 1)) {
            return false;
        }

        return true;
    }

    private function __addInitAttribute()
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($modelAttribute, 'AttributeGroup');

        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = empty($data['attribute_group_select']) ? 0 : $data['attribute_group_select'];

        $attributeGroups = $attributeGroupModel->getByModule($this->request->vs(0));
        $this->view->addGlobal('attributeSets', $attributeGroups);

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $modelAttribute->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $modelAttribute->getTypes());
            } catch (VSException $e) {
                $this->setErrors($e->message());
            }
        }
    }

    private function __duplicateInitAttribute($product = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($modelAttribute, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($modelAttribute, 'AttributeItem');

        $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));
        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($product)) {
            $attributeGroup->setObject($product);
            $this->view->addGlobal('attributeGroupSelected', $attributeGroup->getId());
            $this->view->addGlobal('attributes', $modelAttribute->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $modelAttribute->getTypes());
            $this->view->addGlobal('attributeValues', $modelAttribute->getObjectValues($product));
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

        $this->view->addNav($this->lang->t('create_title', 'Tạo Sản phẩm mới'));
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
            'addType'         => 'new',
        ));
    }

    /**
     * Add a product form.
     */
    public function add()
    {
        // Identify product type
        $productType = VSRequest::vs(2);
        // Simple is default type
        if (empty($productType)) {
            $productType = VSProductType::KEY[VSProductType::SIMPLE];
        }

        $productTypeValue = constant('VSProductType::' . VSString::toUpper($productType));

        $hasWeight = 0;
        if ($productType == VSProductType::KEY[VSProductType::SIMPLE] || $productType == VSProductType::KEY[VSProductType::CONFIGURABLE]) {
            $hasWeight = 1;
        }

        $this->__addInitAttribute();

        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->view->addNav($this->lang->t('product_create_title', 'Tạo Sản phẩm mới'));
        // $this->view->addGlobal('showFileResponsive', 1);
        $this->view->renderWithFile('Product/form', array(
            'categories'      => $categories,
            'productType'     => $productTypeValue,
            'hasWeight'       => $hasWeight,
            'optionInputType' => VSProductOptionInputType::getInstance(),
        ));
    }

    private function __editInitAttribute($product = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($modelAttribute, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($modelAttribute, 'AttributeItem');

        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($product)) {
            $attributeGroup->setObject($product);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $modelAttribute->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $modelAttribute->getTypes());
            $this->view->addGlobal('attributeValues', $modelAttribute->getObjectValues($product));
            // ddd("go here");
            // $this->view->addGlobal('listAttributeItems', $attributeItemModel->getIdsByObject($this, $product->getId()));
            // $this->view->addGlobal('listAttributeItemValues', $attributeItemModel->getValuesByObject($this, $product->getId()));
            return;
        }

        // Group haven't been selected on adding action
        // In case the add form submited
        $data            = $this->request->post();
        $groupSelectedId = isset($data['attribute_group_select']) ? $data['attribute_group_select'] : 0;

        $this->view->addGlobal('attributeSets', $attributeGroupModel->getByModule(VSRequest::vs(0)));

        // In case add form submited
        if ($groupSelectedId) {
            try {
                // Just make sure the group existed in database
                $groupSelected = $attributeGroupModel->getItem($groupSelectedId);
                $attributes    = $modelAttribute->getByGroupId($groupSelected->getId());

                $attributeValues = array();
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $modelAttribute->getTypes());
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

        $this->view->addNav($this->lang->t('create_title', 'Tạo Sản phẩm mới'));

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

    /**
     * Check duplicated sku action.
     */
    public function checkSku()
    {
        $message = "true";
        if (VSSetting::s('product_check_duplicate_sku', 0)) {
            $productId  = $this->request->vs(2);
            $productSKU = $this->request->get('sku');

            $result = $this->model->hasSKU($productSKU, $productId);
            if ($result === true) {
                $message = $this->lang->t('product_duplicated_sku', "Mã sản phẩm bị trùng lặp");
            }

        }

        VSJson::response($message);
    }

    public function postSave()
    {
        $product   = $this->__checkEditId();
        $productId = 0;
        if ($product instanceof VSProductEntity) {
            $productId = $product->getId();
        }

        $fileIds    = $this->request->post('hd_file_product_ids');
        $files      = $this->modelFile->getByListIds($fileIds);
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));

        $this->validate->filterRules(array(
            'title'            => 'sanitize_string',
            'sku'              => 'sanitize_string',
            'intro'            => 'sanitize_string',
            'slug'             => 'sanitize_string',
            'title_tag'        => 'sanitize_string',
            'meta_keyword'     => 'sanitize_string',
            'meta_description' => 'sanitize_string',
            'status'           => 'sanitize_numbers',
        ));

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'sku'   => 'required',
            'slug'  => 'required',
            // 'title_tag'  => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);
        // Check duplicated sku
        if (VSSetting::s('product_check_duplicate_sku', 0) && $this->model->hasSKU($data['sku'], $productId)) {
            $errors['sku'] = $this->lang->t('product_duplicated_sku', "Mã sản phẩm bị trùng lặp");
        }

        if (empty($errors)) {
            try {
                // Make clean decimal input number
                $data['price']         = VSString::cleanNumericInput($data['price']);
                $data['special_price'] = VSString::cleanNumericInput($data['special_price']);
                $data['weight']        = isset($data['weight']) ? VSString::cleanNumericInput($data['weight']) : 0;
                $data['quantity']      = VSString::cleanNumericInput($data['quantity']);

                // Converting date
                $data['new_from']     = VSDatetime::parseInputDate($data['new_from']);
                $data['new_to']       = VSDatetime::parseInputDate($data['new_to']);
                $data['special_from'] = VSDatetime::parseInputDate($data['special_from']);
                $data['special_to']   = VSDatetime::parseInputDate($data['special_to']);

                if ($product) {
                    $this->model->edit($productId, $data);
                    $this->setMessage($this->lang->t('edit_success', "Sửa sản phẩm thành công!"));
                } else {
                    $productId = $this->model->add($data);
                    $this->modelFile->addData($fileIds, 'product', $productId);
                    $this->setMessage($this->lang->t('add_success', "Thêm Sản phẩm mới thành công!"));
                }
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            if ($product) {
                $this->__editInitAttribute();
                $this->view->addNav($this->lang->t('product_edit_title', 'Cập nhật sản phẩm'));
            } else {
                $this->__addInitAttribute();
                $this->view->addNav($this->lang->t('product_create_title', 'Tạo sản phẩm mới'));
            }

            $this->setErrors($errors);
            $this->view->renderWithFile('Product/form', array(
                'product'    => $this->model->parseEntity($this->request->post()),
                'categories' => $categories,
                'listFiles'  => $files,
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
            $path = "/add/" . VSProductType::KEY[$data['type']];
        } elseif ($submitType == 'review') {
            $path = "/edit/" . $productId;
        }

        VSRedirect::to(VSRequest::vs(0) . $path . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
    }

    public function postSearch()
    {
        $paramsString = VSUrl::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));

        VSRedirect::to(VSRequest::vs(0) . '&' . $paramsString);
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
