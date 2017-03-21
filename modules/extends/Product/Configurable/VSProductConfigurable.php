<?php
/**
 * Class VSProductConfigurable
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductConfigurable {
    private static $__instance = null;

    public $view = null;
    public $request = null;
    public $model = null;
    public $lang = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance($controller)
    {
        if (null === self::$__instance) {
            self::$__instance = new self($controller);
        }

        return self::$__instance;
    }

    public function __construct($controller)
    {
        $this->view = $controller->view;
        $this->request = $controller->request;
        $this->model = $controller->model;
        $this->lang = $controller->lang;
    }

    /**
     * First action for creating configurion of product.
     */
    private function __create()
    {
        // Attribute installed flag. Attribute must be install to add configurable options
        $isAttributeInstalled = false;
        // Get current products'id as configurable options
        $productIds = $this->request->get('configurable_product_ids');
        // Get current attribute items' id that added
        $attributeItemIds = $this->request->get('configurable_attribute_item_ids');

        // Initialize the title and sku
        $product = null;
        if(empty($productIds)) {
            // No product ids? Just get title and sku from URL parameters
            $title                = $this->request->get('title');
            $sku                  = $this->request->get('sku');
        }
        else {
            $product = $this->model->getItem(current($productIds));
            $title = $product->getTitle();
            $sku = $product->getSku();
        }
        // Get current configurable attributes' id
        $attributeIds = $this->request->get('configurable_attributes');
        $attributeGroupId = $this->request->get('configurable_attribute_group');

        $attributeGroups = array();
        $attributeGroup = null;
        $attributes = array();
        if (VSModule::checkInstall("Attribute")) {
            $isAttributeInstalled = true;

            $modelAttribute      = VSModel::getInstance()->load('Attribute');
            if(!empty($attributeIds)) {
                $attributes = $modelAttribute->getByIds($attributeIds);
            }

            // Get attribute group
            $attributeGroupModel = VSModel::getInstance()->load($modelAttribute, 'AttributeGroup');
            $attributeGroups     = $attributeGroupModel->getByModule($this->request->vs(0));

            if(empty($attributeGroupId) && $product instanceof VSProductEntity) {
                $attributeGroup = $attributeGroupModel->getByObject($product);
                $attributeGroupId = $attributeGroup->getId();
            }

            if(empty($attributes) && !empty($attributeGroupId)) {
                $attributes = $modelAttribute->getByGroupId($attributeGroupId, array(
                    'types' => VSAttributeType::HAS_ITEM
                ));
            }
        }

        $this->view->render('Product/Configurable/create', array(
            'isAttributeInstalled' => $isAttributeInstalled,
            'productTitle'         => $title,
            'productSku'           => $sku,
            'attributeGroups'      => $attributeGroups,
            'attributeGroupId' => $attributeGroupId,
            'attributes' => $attributes,
            'attributeItemIds' => $attributeItemIds
        ));
    }

    /**
     * Get list of attributes with selected group id.
     */
    private function __getAttribute()
    {
        $groupId = $this->request->get('groupId');

        $modelAttribute = VSModel::getInstance()->load('Attribute');
        // Just get attributes that has item type
        $filters = array(
            'load_item' => false,
            'types'     => VSAttributeType::HAS_ITEM,
        );

        $attributes = $modelAttribute->getByGroupId($groupId, $filters);
        $this->view->render('Product/Configurable/attributes', array(
            'attributes' => $attributes,
            'allowMultiple' => VSSetting::s('product_configurable_allow_multiple',0)
        ));
    }

    private function __getAttributeItem()
    {
        $attributeId        = $this->request->vs('3');
        $attributeItemIds = $this->request->get('attribute_item_ids');
        $modelAttribute     = VSModel::getInstance()->load('Attribute');
        $modelAttributeItem = VSModel::getInstance()->load($modelAttribute, "Item");

        try {
            $attribute      = $modelAttribute->getItem($attributeId);
            $attributeItems = $modelAttributeItem->getByAttributeId($attributeId);

            foreach($attributeItemIds as $attributeItemId) {
                if(isset($attributeItems[$attributeItemId])) unset($attributeItems[$attributeItemId]);
            }

        } catch (VSException $e) {
            $attribute      = null;
            $attributeItems = array();
        }

        $this->view->render('Product/Configurable/attribute.items', array(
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
    private function __buildProducts(&$postData = array(), $attributeItems = array())
    {
        $attributeId = VSArray::shift($postData['attributes']);

        $title      = "";
        $sku        = "";
        $data       = array();
        $returnData = array();
        // Deepest processing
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

        $data = $this->__buildProducts($postData, $attributeItems);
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

    /**
     * Review configurable products from selected attributes.
     * These will be created after confirm.
     */
    private function __review()
    {
        $postData = $this->request->post();
        // Get attribute models
        $modelAttribute      = VSModel::getInstance()->load("Attribute");
        $modelAttributeGroup = VSModel::getInstance()->load($modelAttribute, "Group");
        $modelAttributeItem  = VSModel::getInstance()->load($modelAttribute, "Item");
        // Get attribute group id
        $attributeGroup = $modelAttributeGroup->getItem($postData['attribute_group']);
        // List of selected attributes
        $attributes     = $modelAttribute->getByIds($postData['attributes']);

        $attributeItemIds = array();
        foreach ($postData['attributes'] as $key => $attributeId) {
            if (!isset($postData['attribute_' . $attributeId])) {
                unset($postData['attributes'][$key]);
                continue;
            }

            $attributeItemIds = VSArray::merge($attributeItemIds, $postData['attribute_' . $attributeId]);
        }

        $attributeItems = $modelAttributeItem->getByIds($attributeItemIds);
        // Build products recursively
        $productData = $this->__buildProducts($postData, $attributeItems);

        $this->view->render('Product/Configurable/review', array(
            'productData'    => $productData,
            'attributeGroup' => $attributeGroup,
            'attributes'     => $attributes,
            'attributeItems' => $attributeItems,
        ));
    }

    /**
     * Creating products for configurable options.
     * This action called when review submitted.
     */
    private function __createProducts()
    {
        $data = $this->request->post();
        $attributeGroupId = $data['attribute_group_id'];
        $result = array('status' => true);

        try {
            $productIds = array();
            foreach($data['products'] as $productData) {
                $productData['slug'] = VSPath::getInstance()->doSlug($productData['title']);
                $productData['attribute_group_select'] = $attributeGroupId;
                $productData['type'] = VSProductType::SIMPLE;
                $productData['visibility'] = VSProductVisibility::NOT_INDIVIDUALLY;
                $productData['status'] = 1;
                $productData['has_weight'] = 1;
                $productData['is_configuration'] = 1;
                
                $productIds[] = $this->model->add($productData);
            }

            $modelAttribute = VSModel::getInstance()->load("Attribute");
            $attributes = $modelAttribute->getByIds($data['attributes']);

            $products = $this->model->getByIds($productIds);
            if(!empty($products)) {
                $modelAttribute->loadForObjects($products);
            }

            $result['html'] = $this->view->render('Product/Configurable/products',array(
                'configurableProducts' => $products,
                'configurableAttributes' => $attributes,
                'attributeGroupId' => $attributeGroupId
            ),false);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    private function __remove() {
        $result = array('status' => true, 'message' => '');
        $productId = $this->request->post('id');

        try {
            $this->model->remove($productId);
            $result['message'] = $this->lang->t('product_configurale_remove_success',"Xoá sản phẩm thành công");
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Configurable routing function.
     */
    public function process() {
        // Get configurable action.
        $action = $this->request->vs(2);

        switch ($action) {
            case 'remove':
                $this->__remove();
                break;
            case 'add':
                $this->__add();
                break;
            case 'createproduct':
                $this->__createProducts();
                break;
            case 'review':
                $this->__review();
                break;
            case 'attribute':
                $this->__getAttributeItem();
                break;
            case 'attributegroup':
                $this->__getAttribute();
                break;
            default:
                $this->__create();
                break;
        }
    }
}
