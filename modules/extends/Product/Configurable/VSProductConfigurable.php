<?php
/**
 * Class VSProductConfigurable
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
    public static function getInstance($controller, $model)
    {
        if (null === self::$__instance) {
            self::$__instance = new self($controller, $model);
        }

        return self::$__instance;
    }

    public function __construct($controller, $model)
    {
        $this->view = $controller->view;
        $this->request = $controller->request;
        $this->model = $model;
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
        $productIds = $this->request->get('c_pids');
        // Get current attribute items' id that added
        $attributeItemIds = $this->request->get('c_a_iids');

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
        $attributeIds = $this->request->get('c_as');
        $attributeGroupId = $this->request->get('c_a_gr');

        $attributeGroups = [];
        $attributeGroup = null;
        $attributes = [];
        if (VSModule::checkInstall('Attribute')) {
            $isAttributeInstalled = true;

            $modelAttribute      = VSModel::load('Attribute');
            if(!empty($attributeIds)) {
                $attributes = $modelAttribute->getByIds($attributeIds);
            }

            // Get attribute group
            $modelAttributeGroup = VSModel::load($modelAttribute, 'AttributeGroup');
            $attributeGroups     = $modelAttributeGroup->getByModule($this->request->vs(0));

            if(empty($attributeGroupId) && $product instanceof VSProductEntity) {
                $attributeGroup = $modelAttributeGroup->getByObject($product);
                $attributeGroupId = $attributeGroup->getId();
            }

            if(empty($attributes) && !empty($attributeGroupId)) {
                $attributes = $modelAttribute->getByGroupId($attributeGroupId, [
                    'types' => VSAttributeType::HAS_ITEM
                ]);
            }
        }

        $this->view->render('Product/Configurable/create', [
            'isAttributeInstalled' => $isAttributeInstalled,
            'productTitle'         => $title,
            'productSku'           => $sku,
            'attributeGroups'      => $attributeGroups,
            'attributeGroupId' => $attributeGroupId,
            'attributes' => $attributes,
            'attributeItemIds' => $attributeItemIds
        ]);
    }

    /**
     * Get list of attributes with selected group id.
     */
    private function __getAttribute()
    {
        $groupId = $this->request->post('groupId');

        $modelAttribute = VSModel::load('Attribute');
        // Just get attributes that has item type
        $filters = [
            'load_item' => false,
            'types'     => VSAttributeType::HAS_ITEM,
        ];

        $attributes = $modelAttribute->getByGroupId($groupId, $filters);
        return $this->view->render('Product/Configurable/attributes', [
            'attributes' => $attributes,
            'allowMultiple' => VSSetting::s('product_configurable_allow_multiple', 0)
        ], false);
    }

    /**
     * Get list of attribute items after attribute selected.
     *
     * @return void
     */
    private function __getAttributeItem()
    {
        $attributeId        = $this->request->post('attribute_id');
        $attributeItemIds = $this->request->post('attribute_item_ids');
        $modelAttribute     = VSModel::load('Attribute');
        $modelAttributeItem = VSModel::load($modelAttribute, 'Item');

        try {
            $attribute      = $modelAttribute->getItem($attributeId);
            $attributeItems = $modelAttributeItem->getByAttributeId($attributeId);

            foreach($attributeItemIds as $attributeItemId) {
                if(isset($attributeItems[$attributeItemId])) unset($attributeItems[$attributeItemId]);
            }

        } catch (VSException $e) {
            $attribute      = null;
            $attributeItems = [];
        }

        return $this->view->render('Product/Configurable/attribute.items', [
            'attribute'      => $attribute,
            'attributeItems' => $attributeItems,
        ], false);
    }

    /**
     * Build configurable products from selected attributes and attributes' values.
     * This function will build data recursively.
     * @param  array  $postData
     * @param VSAttributeGroupEntity $attributeGroup
     * @param array $attributeItems - List of VSAttributeItemEntity.
     * @return array - Built data
     */
    private function __buildProducts(&$postData = [], $attributeItems = [])
    {
        $attributeId = VSArray::shift($postData['attributes']);

        $title      = '';
        $sku        = '';
        $data       = [];
        $returnData = [];
        // Deepest processing
        if (empty($postData['attributes'])) {
            $title = $postData['product_title'];
            $sku   = $postData['product_sku'];

            foreach ($postData['attribute_' . $attributeId] as $attributeItemId) {
                $returnData[] = [
                    'title'                     => $title . ': ' . $attributeItems[$attributeItemId]->getTitle(),
                    'sku'                       => $sku . '-' . $attributeItems[$attributeItemId]->getId(),
                    'attribute_' . $attributeId => $attributeItemId,
                ];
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

                $loopData                              = [];
                $loopData['title']                     = $title . '-' . $attributeItems[$attributeItemId]->getTitle();
                $loopData['sku']                       = $sku . $attributeItems[$attributeItemId]->getId();
                $loopData['attribute_' . $attributeId] = $attributeItemId;
                $loopData                              = VSArray::merge($loopData, $row);

                $returnData[] = $loopData;
            }
        }

        return $returnData;
    }

    private function __processData() {
        $postData = $this->request->post();
        // Get attribute models
        $modelAttribute      = VSModel::load('Attribute');
        $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
        $modelAttributeItem  = VSModel::load($modelAttribute, 'Item');
        // Get attribute group id
        $attributeGroup = $modelAttributeGroup->getItem($postData['attribute_group']);
        // List of selected attributes
        $attributes     = $modelAttribute->getByIds($postData['attributes']);

        $attributeItemIds = [];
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
        
        return [
            'productTitle' => $postData['product_title'],
            'productSku' => $postData['product_sku'],
            'productData'    => $productData,
            'attributeGroup' => $attributeGroup,
            'attributes'     => $attributes,
            'attributeItems' => $attributeItems,
        ];
    }

    /**
     * Review configurable products from selected attributes.
     * These products will be just logical creating, not saved in database yet.
     */
    private function __preview()
    {
        $data = $this->__processData();
        return $this->view->render('Product/Configurable/preview', $data, false);
    }

    /**
     * Creating products for configurable options.
     * This action called when preview submitted.
     * These products just logical creating and not saved in database yet.
     */
    private function __addProducts()
    {
        $data = $this->__processData();
        return $this->view->render('Product/Configurable/products', $data, false);
    }

    // private function __remove() {
    //     $result = ['status' => true, 'message' => ''];
    //     $productId = $this->request->post('id');

    //     try {
    //         $this->model->remove($productId);
    //         $result['message'] = $this->lang->t('product_configurale_remove_success','Xoá sản phẩm thành công');
    //     }
    //     catch(VSException $e) {
    //         $result['status'] = false;
    //         $result['message'] = $e->message();
    //     }

    //     VSJson::response($result);
    // }
    
    /**
     * Action called when click manually add button.
     * It will display list of products by specified group and attributes.
     *
     * @return void
     */
    private function __displayProducts() {
        $data = $this->request->get();
        
        try {
            // Temporary comment, this seem from old type of process
            // On new process just get list of products from specified attribute group & attributes
            // if(!empty($data['product_id'])) {
            //     $parentProduct = $this->model->getItem($data['product_id']);
            //     $products = $this->model->getByConfiguration($data['product_id'], $data['configuration']['attributes']);
            // }

            $modelAttribute = VSModel::load('Attribute');
            $attributes = $modelAttribute->getByIds($data['configuration']['attributes']);
            $products = $this->model->getByAttributes($attributes, [
                'type' => [VSProductType::SIMPLE, VSProductType::VIRTUAL]
            ]);
            // $products = $this->model->getByAttributeGroup($attributeGroup, $attributes);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }
        
        $this->view->render('Product/Configurable/products.select', [
            'attributes' => $attributes,
            // 'parentProduct' => $parentProduct,
            'products' => $products
        ]);
    }

    private function __manualAdd() {
        $data = $this->request->post();
        // $parentProductId = $this->request->post('parent_product_id');
        
        $vars = [];
        $template = 'products.saved';

        $modelAttribute = VSModel::load('Attribute');
        $attributes = $modelAttribute->getByIds($data['configuration']['attributes']);
        $vars['attributes'] = $attributes;
        if(!empty($parentProductId)) {
            $this->model->start();
            $this->model->addToConfiguration($parentProductId, $productIds);
            $this->model->end();

            $vars['product'] = $this->model->getItem($parentProductId);
        }
        else {
            $template = 'products.row';
            $products = $this->model->getByIds($data['product_ids']);
            $modelAttribute->loadByObjects($products);
            $vars['products'] = $products;
        }

        return $this->view->render('Product/Configurable/'.$template, $vars, false);
    }

    private function __remove() {
        $itemId = $this->request->post('id');

        return $this->model->removeConfigurationItem($itemId);
    }

    /**
     * Configurable routing function.
     */
    public function process($index = 2) {
        // Get configurable action.
        $action = $this->request->vs($index);

        switch ($action) {
            case 'remove':
                $output = $this->__remove();
                break;
            /**
             * This action called when submit selected product from manually add list
             */
            case 'manualadd':
                $output = $this->__manualAdd();
                break;
            /**
             * This action called when click manually add button
             * It will display all products in specified group and attributes
             */
            case 'products':
                $output = $this->__displayProducts();
                break;
            /**
             * After previewing and submit, this action will be called and add products to parent product form.
             */
            case 'addproducts':
                $output = $this->__addProducts();
                break;
            /**
             * Action call when submited in a form that group, attributes, attribute items selected
             * This will generate list of products as configuration for parent products.
             * Products will be just logically created and not saved in database yet.
             */
            case 'preview':
                $output = $this->__preview();
                break;
            /**
             * Action call when check attribute to create new configuration
             * This will display list of attribute items to select for configuration
             */
            case 'attribute':
                $output = $this->__getAttributeItem();
                break;
            /**
             * Action call when select an attribute group to create new configuration
             * This will display list of attributes of seleted group
             */
            case 'attributegroup':
                $output = $this->__getAttribute();
                break;
            /**
             * First display when click create new configuration
             * This will display list of groups to select for configuration
             */
            default:
                $output = $this->__create();
                break;
        }

        return $output;
    }
}
