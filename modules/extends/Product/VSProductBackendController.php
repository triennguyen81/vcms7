<?php
/**
 * Class VSProductBackendController
 *
 * @category  Module
 * @package   Product
 * @author    BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version   1.4
 * @since     VCMS 7.1, Product 1.0
 */

class VSProductBackendController extends VSControllerBackend
{
    private static $__instance = null;

    /**
     * GetInstance
     *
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

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý Sản phẩm'), $link);
    }

    public function postProduct()
    {
        $productId = $this->request->post('product_id');
        $result    = ['status' => true, 'message' => ''];

        try {
            $product = $this->model->getItem($productId);
            $unit    = null;
            if (!empty($product->getUnitId())) {
                $modelUnit = VSModel::load($this->model, 'Unit');
                $unit      = $modelUnit->getItem($product->getUnitId());
            }

            $dataProduct = $product->toArray();
            if (null !== $unit) {
                $dataProduct['unit'] = $unit->toArray();
            }

            $result['product'] = $dataProduct;
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Get unit of specified product's id.
     */
    public function postProductUnit()
    {
        $productId = $this->request->post('product_id');
        $result    = ['status' => true, 'message' => ''];

        try {
            $product        = $this->model->getItem($productId);
            $modelUnit      = VSModel::load($this->model, 'Unit');
            $unit           = $modelUnit->getItem($product->getUnitId());
            $result['unit'] = array(
                'id'    => $unit->getId(),
                'title' => $unit->getTitle(),
            );
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function unit()
    {
        $this->view->render('Product/Unit/form');
    }

    private function __suggestProduct($keyword, $ignoreIds)
    {
        $products = $this->model->suggest($keyword, $ignoreIds);

        $result = [];
        foreach ($products as $product) {
            $a['id']   = $product->getId();
            $a['text'] = $product->getTitle();
            $result[]  = $a;
        }

        if (empty($result)) {
            if ($this->model->countByKeyword($keyword) > 0) {
                $result[] = ['hasSelected' => true];
            }
        }

        return $result;
    }

    private function __suggestUnit($keyword)
    {
        $modelUnit = VSModel::load($this->model, 'Unit');
        $units     = $modelUnit->suggest($keyword);

        $result = [];
        foreach ($units as $unit) {
            $a['id']   = $unit->getId();
            $a['text'] = $unit->getTitle();
            $result[]  = $a;
        }

        return $result;
    }

    /**
     * Suggest a product for auto complete form.
     */
    public function suggest()
    {
        $keyword   = $this->request->get('keyword');
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');
        $type      = $this->request->vs(2);

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        switch ($type) {
        case 'unit':
            $result = $this->__suggestUnit($keyword);
            break;
        default:
            $result = $this->__suggestProduct($keyword, $ignoreIds);
            break;
        }

        VSJson::response($result);
    }

    public function postDeleteTierPrice()
    {
        $id     = $this->request->post('id');
        $result = ['status' => true];
        try {
            $modelTierPrice = VSModel::load($this->model, 'TierPrice/');
            $modelTierPrice->deleteItem($id);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postUpdateQuantity()
    {
        VSJson::process(
            function () {
                $id       = $this->request->post('id');
                $quantity = $this->request->post('quantity');
                $this->model->updateField($id, 'quantity', $quantity);
            }
        );
    }

    public function quantity()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $filters    = $this->request->get();

        try {
            if (!empty($filters['sort'])) {
                $filters['sort'] = [$filters['sort'] => empty($filters['order']) ? 'asc' : $filters['order']];
            } else {
                $filters['sort'] = ['quantity' => 'ASC'];
            }

            $filters['type'] = [VSProductType::VIRTUAL, VSProductType::SIMPLE];

            $list = $this->model->getAll($filters);

            VSFileHandler::requestFeatured('Product', VSArray::keys($list));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $list = [];
        }

        $this->view->render(
            'Product/quantity', array(
            'list'       => $list,
            'categories' => $categories,
            'paging'     => $this->model->getPaging(),
            )
        );
    }

    public function postImport()
    {
        // Getting submit data
        $file = $this->request->files('import_file');

        try {
            $excel = VSFileTypeSpreadsheet::read($file['tmp_name']);
            // Remove temporary file
            VSFile::unlink($file['tmp_name']);
            $excel->setActiveSheetIndex(0);
            
            $modelAttribute = VSModel::load('Attribute');

            $fields     = [];
            $fieldCount = 0;
            $aFields    = [];
            $products   = [];
            $attributes = [];
            // Worksheet loop
            foreach ($excel->getWorksheetIterator() as $worksheet) {
                foreach ($worksheet->getRowIterator() as $row) {
                    // Product data
                    $product = [];
                    // Attribute data of product
                    $attr = [];
                    // For tracking column => value of each row
                    $cellIndex = 0;

                    $cellInterator = $row->getCellIterator();
                    $cellInterator->setIterateOnlyExistingCells(false);
                    foreach ($cellInterator as $cell) {
                        // First row, assign to field name
                        if ($row->getRowIndex() == 1) {
                            $fieldName = $cell->getCalculatedValue();
                            // Product fields
                            if (VSString::has($fieldName, 'products_')) {
                                $fields[$cellIndex] = $fieldName;
                                continue;
                            }
                            // Attribute fields
                            $aFields[$cellIndex]    = $fieldName;
                            $attribute              = $modelAttribute->getByKey($fieldName);
                            $attributes[$fieldName] = $attribute;
                            continue;
                        }
                        // Produt data
                        if ($cellIndex < $fieldCount) {
                            $product[$fields[$cellIndex]] = '' . $cell->getCalculatedValue();
                        } else {
                            if (!isset($aFields[$cellIndex])) {
                                break;
                            }

                            $attr[$aFields[$cellIndex]] = '' . $cell->getCalculatedValue();
                        }
                        $cellIndex++;
                    }

                    if ($row->getRowIndex() == 1) {
                        $fieldCount = count($fields);
                    }

                    // Editing product
                    if ($row->getRowIndex() > 1) {
                        // $products[] = $product;
                        // $attributes[] = $attribute;
                        $this->model->importRow(VSArray::shift($product), $product, $attributes, $attr);
                    }
                }
            }

            $msg = $this->lang->t('product_import_success', 'Sản phẩm đã được cập nhật dữ liệu thành công');
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('product');
    }

    public function export()
    {
        $data = $this->model->export();
        VSFile::exportExcel($data);
    }

    public function postTierUpdate()
    {
        $id     = $this->request->post('id');
        $type   = $this->request->post('type');
        $value  = $this->request->post('value');
        $result = ['status' => true, 'message' => ''];

        try {
            $modelTierPrice = VSModel::load($this->model, 'TierPrice/');
            $modelTierPrice->updateField($id, $type, $value);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Configurable process.
     */
    public function configuration()
    {
        include_once 'Configurable/VSProductConfigurable.php';
        return VSProductConfigurable::getInstance($this, $this->model)->process();
    }

    /**
     * Just for catching post method.
     */
    public function postConfiguration()
    {
        VSJson::process(
            function () {
                $result['html'] = $this->configuration();
            
                return $result;
            }
        );
    }

    /**
     * Action called when select product to add to a bundle option.
     */
    public function postSelectList()
    {
        VSJson::process(
            function () {
                $itemIds = $this->request->post('chkId');
                $items   = $this->model->getByIds($itemIds);

                $customTemplate = $this->request->post('template');
                if (empty($customTemplate)) {
                    $template = 'Product/list.products';
                } else {
                    $template = $customTemplate;
                }

                VSFileHandler::requestFeatured('Product', VSArray::keys($items));

                $result['html'] = $this->view->render(
                    $template, [
                    'items' => $items
                    ], false
                );

                return $result;
            }
        );
    }

    /**
     * Listing products action to add to somewhere (an HTML container).
     */
    public function selectList()
    {
        $containerId = $this->request->get('productContainerId');
        $type_list = $this->request->get('type_list');
        $dataFilter               = $this->request->get();
        $dataFilter['ignore_ids'] = $this->request->get('i_ids');

        try {
            $products   = $this->model->getAll($dataFilter);
            $categories = $this->modelCategory->getByModule('Product');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSFileHandler::requestFeatured('Product', VSArray::keys($products));

        $this->view->render(
            'Product/list.select', [
            'products'    => $products,
            'productContainerId' => $containerId,
            'categories'  => $categories,
            'filters'     => $dataFilter,
            'type_list'   => $type_list,
            ]
        );
    }

    public function postAddOptionItem()
    {
        $responseData = array(
            'result'  => true,
            'message' => '',
        );

        try {
            $optionItemModel = VSModel::load($this->model, 'Option/OptionItem');
            $data            = array(
                'product_option_items_option_id'  => intval($this->request->post('optionId')),
                'product_option_items_price'      => VSString::cleanNumericInput($this->request->post('price')),
                'product_option_items_price_type' => intval($this->request->post('priceType')),
                'product_option_items_sku'        => $this->request->post('sku'),
                'product_option_items_order'      => $this->request->post('order'),
            );
            $itemId                  = $optionItemModel->addItemWithoutValue($data);
            $responseData['message'] = $this->lang->t('product_add_option_item_success', 'Thêm thuộc tính mới cho tuỳ chọn thành công!');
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
            $optionItemModel = VSModel::load($this->model, 'Option/OptionItem');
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
            $optionItemModel = VSModel::load($this->model, 'Bundle/BundleOptionItem');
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
            $optionModel = VSModel::load($this->model, 'Option/');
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
            $optionModel = VSModel::load($this->model, 'Bundle/BundleOption');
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
            $optionItemModel = VSModel::load($this->model, 'Bundle/BundleOptionItem');
            $itemIds         = $optionItemModel->addByProducts($optionId, $items);
            $items           = $optionItemModel->getByIds($itemIds);
        }

        $this->view->render(
            'Product/Bundle/bundle.option', array(
            'items'    => $items,
            'optionId' => $optionId,
            'ajax'     => true,
            'addType'  => $addType,
            )
        );
    }

    public function postDeleteRelated()
    {
        VSJson::process(
            function () {
                $objectId   = $this->request->post('object_id');
                $objectType = $this->request->post('object_type');
                $relatedId  = $this->request->post('product_id');


                $this->model->deleteRelated($objectType, $objectId, [$relatedId]);
                $result['message'] = $this->lang->t('product_delete_related_success', 'Xoá sản phẩm liên quan thành công!');

                return $result;
            }
        );
    }

    // public function postRelated()
    // {
    //     $itemIds   = $this->request->post('chkId');
    //     $items     = $this->model->getByIds($itemIds);
    //     $addType   = $this->request->post('addType');
    //     $productId = $this->request->post('productId');

    //     // Add related products to saved product
    //     if ($addType == 'edit') {
    //         $this->model->start();
    //         $this->model->addToObject($this, $productId, $itemIds);
    //         $this->model->end();
    //     }

    //     VSFileHandler::requestFeatured('Product', VSArray::keys($items));

    //     $this->view->render('Product/related.items', array(
    //         'items'   => $items,
    //         'ajax'    => true,
    //         'addType' => $addType,
    //     ));
    // }

    // public function related()
    // {
    //     // Adding type
    //     $addType                  = $this->request->vs(2);
    //     $dataFilter['ignore_ids'] = $this->request->get('related_product_ids');

    //     $productId = 0;
    //     if ($productId = intval($this->request->vs(3))) {
    //         $dataFilter['ignore_ids'][] = $productId;
    //     }

    //     try {
    //         $products = $this->model->getAll($dataFilter);
    //     } catch (VSException $e) {
    //         VSAlert::setError($e->message());
    //     }

    //     VSFileHandler::requestFeatured('Product', VSArray::keys($products));

    //     $this->view->make(array(
    //         'products'  => $products,
    //         'paging'    => $this->model->getPaging(),
    //         'productId' => $productId,
    //         'addType'   => $addType,
    //     ));
    // }

    public function bundle()
    {
        // Adding type
        $addType = $this->request->vs(2);
        // Product types filter
        $dataFilter['type'] = [VSProductType::SIMPLE, VSProductType::VIRTUAL];
        // Option id
        $optionId = $this->request->vs(3);
        if ($addType == 'new') {
            $dataFilter['ignore_ids'] = $this->request->get('option_item_' . $optionId);
        } else {
            $dataFilter['ignore_ids'] = $this->request->get('option_item_saved_' . $optionId);
        }

        try {
            $products = $this->model->getAll($dataFilter);

            VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render(
            'Product/Bundle/bundle', array(
            'products' => $products,
            'paging'   => $this->model->getPaging(),
            'optionId' => $optionId,
            'addType'  => $addType,
            )
        );
    }

    public function index()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $filters    = $this->request->get();

        try {
            if (!empty($filters['sort'])) {
                $filters['sort'] = [$filters['sort'] => empty($filters['order']) ? 'asc' : $filters['order']];
            }

            if (VSSetting::s('product_admin_hide_configuration_product', 0) == 1) {
                $filters['simple'] = ['is_configuration' => 0];
            }

            $products = $this->model->getAll($filters);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $products = [];
        }

        VSFileHandler::requestFeatured('product', VSArray::keys($products));

        $this->view->render(
            'Product/index', array(
            'products'   => $products,
            'categories' => $categories,
            'paging'     => $this->model->getPaging(),
            )
        );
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

        $modelAttribute      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($modelAttribute, 'AttributeGroup');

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

                $attributeValues = [];
                foreach ($attributes as $attribute) {
                    $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
                }

                $this->view->addGlobal('attributeGroupSelected', $groupSelectedId);
                $this->view->addGlobal('attributes', $attributes);
                $this->view->addGlobal('attributeValues', $attributeValues);
                $this->view->addGlobal('types', $modelAttribute->getTypes());
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }
    }

    private function __duplicateInitAttribute($product = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($modelAttribute, 'AttributeGroup');
        $attributeItemModel  = VSModel::load($modelAttribute, 'AttributeItem');

        $attributeCategoryGroupIds = VSArray::keys($attributeGroupModel->getByModule('Category'));
        $attributeGroups           = $attributeGroupModel->getByModule(VSRequest::vs(0));
        foreach ($attributeGroups as $groupId => $attributeGroup) {
            if (in_array($groupId, $attributeCategoryGroupIds)) {
                unset($attributeGroups[$groupId]);
            }

        }

        $this->view->addGlobal('attributeSets', $attributeGroups);
        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($product)) {
            $attributeGroup->setObject($product);
            $this->view->addGlobal('attributeGroupSelected', $attributeGroup->getId());
            $this->view->addGlobal('attributes', $modelAttribute->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $modelAttribute->getTypes());
            $this->view->addGlobal('attributeValues', $modelAttribute->getObjectValues($product));
            return;
        }
    }

    public function duplicate()
    {
        $id      = $this->request->vs(2);
        $product = $this->model->getItem($id);

        $categories = $this->modelCategory->getByModule($this->request->vs(0));

        $this->__duplicateInitAttribute($product);

        $this->view->addNav($this->lang->t('product_create_title', 'Tạo Sản phẩm mới'));
        // Reset some data
        $product->setId('');
        $product->setSlug(VSPath::getInstance()->doSlug($product->getSlug()));

        $products = $this->model->getItems();
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        VSFileHandler::requestFeatured('Article', VSArray::keys($product->articles()));

        $this->view->render(
            'Product/form', array(
            'categories'      => $categories,
            'product'         => $product,
            'hasWeight'       => $product->hasWeight(),
            'productType'     => $product->getType(),
            'optionInputType' => VSProductOptionInputType::getInstance(),
            'addType'         => 'new',
            )
        );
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

        // $this->__addInitAttribute();

        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        if ($rootCategory->size() > 100) {
            $categories = $this->modelCategory->getChildren($rootCategory->getId());
        } else {
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
        }

        $this->view->addNav($this->lang->t('product_create_title', 'Tạo Sản phẩm mới'));
        // $this->view->addGlobal('showFileResponsive', 1);
        $this->view->render(
            'Product/form', array(
            'categories'      => $categories,
            'categorySize'    => $rootCategory->size(),
            'productType'     => $productTypeValue,
            'hasWeight'       => $hasWeight,
            'optionInputType' => VSProductOptionInputType::getInstance(),
            )
        );
    }

    private function __editInitAttribute($product = null)
    {
        if ($this->__attributeInit() === false) {
            return;
        }

        $modelAttribute      = VSModel::load('Attribute');
        $attributeGroupModel = VSModel::load($modelAttribute, 'AttributeGroup');
        $attributeItemModel  = VSModel::load($modelAttribute, 'AttributeItem');

        // On adding action, group have been selected
        if ($attributeGroup = $attributeGroupModel->getByObject($product)) {
            $attributeGroup->setObject($product);
            $this->view->addGlobal('attributeGroup', $attributeGroup);
            $this->view->addGlobal('attributes', $modelAttribute->getByGroupId($attributeGroup->getId()));
            $this->view->addGlobal('types', $modelAttribute->getTypes());
            $this->view->addGlobal('attributeValues', $modelAttribute->getObjectValues($product));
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

                $attributeValues = [];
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
        $product = $this->_checkRequestId();
        if(null === $product) {
            VSAlert::setError('No product id specified to edit');
            VSRedirect::to(VSRequest::referrer());
        }

        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));

        if ($rootCategory->size() > 100) {
            $categories = $this->modelCategory->getChildren($rootCategory->getId());
        } else {
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
        }

        // $this->__editInitAttribute($product);

        $productIds = array_keys($product->getRelatedProducts());

        $this->view->addNav($this->lang->t('product_create_title', 'Tạo Sản phẩm mới'));

        $vars = [
            'categories'      => $categories,
            'categorySize'    => $rootCategory->size(),
            'product'         => $product,
            'hasWeight'       => $product->hasWeight(),
            'productType'     => $product->getType(),
            'optionInputType' => VSProductOptionInputType::getInstance(),
        ];

        // Load configurable group id
        if ($product->getType() == VSProductType::CONFIGURABLE) {
            $firstConfigurableProduct = current($product->configurableProducts());

            if (null !== $firstConfigurableProduct) {
                $modelAttribute           = VSModel::load('Attribute');
                $modelAttributeGroup      = VSModel::load($modelAttribute, 'Group');
                $attributeGroup           = $modelAttributeGroup->getByObject($firstConfigurableProduct);
                $vars['attributeGroupId'] = $attributeGroup->getId();
            }
        }

        $products = $this->model->getItems();
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        VSFileHandler::requestFeatured('Article', VSArray::keys($product->articles()));

        $this->view->render('Product/form', $vars, $product->getId());
    }

    public function postUpdateBundleItemOrder()
    {
        $optionItemModel = VSModel::load($this->model, 'Bundle/BundleOptionItem');

        $id    = $this->request->post('id');
        $order = $this->request->post('order');

        try {
            $optionItemModel->updateOrder($id, $order);
            VSJson::response(['status' => 'success']);
        } catch (VSException $e) {
            VSJson::response(
                array(
                'msg'    => $e->message(),
                'status' => 'error',
                )
            );
        }
    }

    public function postUpdateOptionItemValue()
    {
        $optionItemModel = VSModel::load($this->model, 'Option/OptionItem');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');
        $type  = $this->request->post('type');

        try {
            $newValue = $optionItemModel->updateValue($id, $type, $name, $value);
            VSJson::response(['value' => $newValue]);
        } catch (VSException $e) {
            VSJson::response(
                array(
                'msg'    => $e->message(),
                'status' => 'error',
                )
            );
        }
    }

    public function postUpdateOptionItem()
    {
        $optionItemModel = VSModel::load($this->model, 'Option/OptionItem');

        $id       = $this->request->post('pk');
        $name     = $this->request->post('name');
        $value    = $this->request->post('value');
        $dataType = $this->request->post('type');

        if ($dataType == 'numeric') {
            $value = VSString::cleanNumericInput($value);
        }

        try {
            $newValue = $optionItemModel->updateField($id, $name, $value);
            VSJson::response(['value' => $newValue]);
        } catch (VSException $e) {
            VSJson::response(
                array(
                'msg'    => $e->message(),
                'status' => 'error',
                )
            );
        }
    }

    public function postUpdateBundleOptionItem()
    {
        $optionItemModel = VSModel::load($this->model, 'Bundle/BundleOptionItem');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $optionItemModel->updateField($id, $name, $value);
            VSJson::response(['value' => $newValue]);
        } catch (VSException $e) {
            VSJson::response(
                array(
                'msg'    => $e->message(),
                'status' => 'error',
                )
            );
        }
    }

    public function postUpdateOptionField()
    {
        $optionModel = VSModel::load($this->model, 'Option/');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $optionModel->updateField($id, $name, $value);
            VSJson::response(['value' => $newValue]);
        } catch (VSException $e) {
            VSJson::response(
                array(
                'msg'    => $e->message(),
                'status' => 'error',
                )
            );
        }
    }

    public function postUpdateBundleOptionField()
    {
        $optionModel = VSModel::load($this->model, 'Bundle/BundleOption');

        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $newValue = $optionModel->updateField($id, $name, $value);
            VSJson::response(['value' => $newValue]);
        } catch (VSException $e) {
            VSJson::response(
                array(
                'msg'    => $e->message(),
                'status' => 'error',
                )
            );
        }
    }

    /**
     * Check duplicated sku action.
     */
    public function checkSku()
    {
        $message = 'true';
        if (VSSetting::s('product_check_duplicate_sku', 0)) {
            $productId  = $this->request->vs(2);
            $productSKU = $this->request->get('sku');

            $result = $this->model->hasSKU($productSKU, $productId);
            if ($result === true) {
                $message = $this->lang->t('product_duplicated_sku', 'Mã sản phẩm bị trùng lặp');
            }

        }

        VSJson::response($message);
    }

    public function postQuickSave()
    {
        $result = ['status' => true, 'message' => ''];

        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        if ($rootCategory->size() > 100) {
            $categories = $this->modelCategory->getChildren($rootCategory->getId());
        } else {
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
        }

        $this->validate->filterRules(
            array(
            'title'            => 'sanitize_string',
            'sku'              => 'sanitize_string',
            'slug'             => 'sanitize_string',
            'title_tag'        => 'sanitize_string',
            'meta_keyword'     => 'sanitize_string',
            'meta_description' => 'sanitize_string',
            'status'           => 'sanitize_numbers',
            )
        );

        $valid = [
            'title' => 'required',
            'sku'   => 'required',
        ];

        if (VSSetting::s(VSRequest::vs(0) . '_use_slug', 1)) {
            $valid['slug'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $valid, false);

        $errors = $this->validate->getErrors($this);
        // Check duplicated sku
        if (VSSetting::s('product_check_duplicate_sku', 0)
            && $this->model->hasSKU($this->request->post('sku'))
        ) {
            $errors['sku'] = $this->lang->t('product_duplicated_sku', 'Mã sản phẩm bị trùng lặp');
        }

        if (empty($errors)) {
            try {
                $this->model->start();
                $productId = $this->model->add($data);
                $this->model->end();

                VSAlert::setSuccess($this->lang->t('product_add_success', 'Thêm Sản phẩm mới thành công!'));

                $data['id']        = $productId;
                $result['product'] = $data;
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $result['status']  = false;
            $result['message'] = VSString::implode('<br />', $errors);
        }

        VSJson::response($result);
    }

    public function postSave()
    {
        $product   = $this->_checkRequestId();
        $productId = 0;
        if ($product instanceof VSProductEntity) {
            $productId = $product->getId();
        }

        $rootCategory = $this->modelCategory->getModuleRoot($this->request->vs(0));
        if ($rootCategory->size() > 100) {
            $categories = $this->modelCategory->getChildren($rootCategory->getId());
        } else {
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
        }

        $this->validate->filterRules(
            [
            'title'            => 'sanitize_string',
            'sku'              => 'sanitize_string',
            'slug'             => 'sanitize_string',
            'title_tag'        => 'sanitize_string',
            'meta_keyword'     => 'sanitize_string',
            'meta_description' => 'sanitize_string',
            'status'           => 'sanitize_numbers',
            ]
        );

        $valid = [
            'title' => 'required',
            'sku'   => 'required',
        ];

        if (VSSetting::s(VSRequest::vs(0) . '_seo_use_slug', 1)) {
            $valid['slug'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $valid, false);

        $errors = $this->validate->getErrors($this);
        // Check duplicated sku
        if (VSSetting::s('product_check_duplicate_sku', 0) && $this->model->hasSKU($data['sku'], $productId)) {
            $errors['sku'] = $this->lang->t('product_duplicated_sku', 'Mã sản phẩm đã tồn tại, vui lòng nhập lại mã khác');
        } else {
            // Check if user input too long SKU
            $data['sku'] = trim($data['sku']);
            $skuLength   = 50;
            if (strlen($data['sku'] > $skuLength)) {
                $data['sku'] = substr($data['sku'], 0, $skuLength);
                VSAlert::setWarning(
                    VSString::format(
                        $this->lang->t('product_long_sku_warning', 'Mã sản phẩm bạn nhập dài hơn %d ký tự, hệ thống tự động cắt bớt thành %s'),
                        $skuLength, $data['sku']
                    )
                );
            }
        }

        if (empty($errors)) {
            try {
                // Get back some lost data after validated
                $data['tier_quantities'] = $this->request->post('tier_quantities');
                $data['tier_prices']     = $this->request->post('tier_prices');

                // Converting date
                $data['new_from']     = empty($data['new_from']) ? date('Y-m-d', time()) : VSDateTime::parseInputDate($data['new_from']);
                $data['new_to']       = empty($data['new_to']) ? date('Y-m-d', time()) : VSDateTime::parseInputDate($data['new_to']);
                $data['special_from'] = empty($data['special_from']) ? date('Y-m-d h:i:s', time()) : VSDateTime::parseInputDate($data['special_from']);
                $data['special_to']   = empty($data['special_to']) ? date('Y-m-d h:i:s', time()) : VSDateTime::parseInputDate($data['special_to']);

                $this->model->start();
                if (null !== $product) {
                    $updatedProduct = $this->model->edit($productId, $data);
                    // Set real path of product
                    $realPath = $this->request->vs(0) . '/detail/' . $product->getId();
                    // Deleting cache
                    VSCache::delete($realPath);
                    // Get public URL
                    $publicURL = VSPath::getAlias($realPath, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(
                        VSString::format(
                            $this->lang->t('product_edit_success', 'Sản phẩm <b>%s (#%d)</b> được cập nhật thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                            $product->getTitle(), $product->getId(), $publicURL
                        )
                    );

                    if (VSSetting::s(VSRequest::vs(0) . '_seo_use_slug', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->editPath($product, $updatedProduct);
                    }
                } else {
                    $productId = $this->model->add($data);
                    $product   = $this->model->getItem($productId);

                    $publicURL = VSPath::getAlias($this->request->vs(0) . '/detail/' . $productId, VSPath::NON_REDIRECT);
                    VSAlert::setSuccess(
                        VSString::format(
                            $this->lang->t('product_add_success', 'Thêm sản phẩm mới <b>%s (#%d)</b> thành công! <a href=\'%s\' target=\'_blank\'>Xem nội dung ngoài website</a>.'),
                            $product->getTitle(), $product->getId(), $publicURL
                        )
                    );

                    // Add article path
                    if (VSSetting::s(VSRequest::vs(0) . '_seo_use_slug', 1)) {
                        $modelPath = VSModel::load('Path');
                        $modelPath->addPath($product);
                    }
                }

                // if ($product->isConfigurable() && VSSetting::s($this->request->vs(0) . '_configuration_price', 0) == 0) {
                //     $this->model->syncConfigurablePrice($product);
                // }

                // Submiting Google
                // if(VSModule::checkInstall('Seo')) {
                //     $URL = BASE_URL.$this->lang->getContentLanguage()->getItemSlug().'/'.$product->getItemSlug();
                //     if(VSGoogleIndexing::updateURL($URL)) {
                //         VSLog::save(VSString::format(
                //             $this->lang->t('product_log_add_google_success', 'Sản phẩm <b><a href="%s">%s (#%d)</a></b> được gửi đến Google index thành công'),
                //             $URL, $data['title'], $product->getId()
                //         ), '', $product);
                //     }
                //     else {
                //         VSLog::save(VSString::format(
                //             $this->lang->t('product_log_add_google_fail', 'Sản phẩm <b><a href="%s">%s (#%d)</a></b> được gửi đến Google index thất bại'),
                //             $URL, $data['title'], $product->getId()
                //         ), '', $product);
                //     }
                // }

                $this->model->end();
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            if ($product) {
                $this->view->addNav($this->lang->t('product_edit_title', 'Cập nhật sản phẩm'));
            } else {
                $this->view->addNav($this->lang->t('product_create_title', 'Tạo sản phẩm mới'));
            }

            VSAlert::setError($errors);
            $this->view->render(
                'Product/form', array(
                'product'      => $this->model->parseInput($this->request->post()),
                'categories'   => $categories,
                'categorySize' => $rootCategory->size(),
                )
            );
            return;
        }

        if (VSRequest::get('back')) {
            VSRedirect::to(VSRequest::get('back') . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        }

        // Identify submit routing
        $submitType = $this->request->post('submit');
        $path       = '';
        if ($submitType == 'duplicate') {
            $path = '/' . $submitType . '/' . $productId;
        } elseif ($submitType == 'add') {
            $path = '/add/' . VSProductType::KEY[$data['type']];
        } elseif ($submitType == 'review') {
            $path = '/edit/' . $productId;
        }

        VSRedirect::to(VSRequest::vs(0) . $path . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), ['vs', 'page']));

        VSRedirect::to(VSRequest::vs(0) . '&' . $paramsString);
    }

    /**
     * apply for ajax call
     *
     * @return json array of products include id, title and image
     */
    public function searchByTitle()
    {
        $kw   = $this->request->get('kw');
        $data = [];

        try {
            $listProducts = $this->model->searchAdvanced($kw, '', '', true);
        } catch (VSException $e) {
            $data['error'] = $e->message();
        }

        if (isset($listProducts['list']) && !empty($listProducts['list'])) {
            VSFileHandler::requestFeatured('Product', VSArray::keys($listProducts['list']));
            $fileHandler = VSFileHandler::load();

            foreach ($listProducts['list'] as $k => $v) {
                $tmp = array(
                    'id'    => $v->getId(),
                    'title' => $v->getTitle(),
                );

                if (!empty($fileHandler->getFeatured($v))) {
                    $tmp['image'] = $fileHandler->getFeatured($v)->getThumbURL(60, 60);
                }

                $data[] = $tmp;
            }
        }

        VSJson::response($data);
    }
    public function approve()
    {
        $get = $this->request->get();
        $productId = $this->request->vs(2);
        if($get['page']) {
            $page = '&page='.$get['page'];
        }
        $this->model->approveProduct($productId);
        VSRedirect::to('product'.$page);
    }
    public function disapprove()
    {
        $get = $this->request->get();
        $productId = $this->request->vs(2);
        if($get['page']) {
            $page = '&page='.$get['page'];
        }
        $this->model->disapproveProduct($productId);
        VSRedirect::to('product'.$page);
    }
    public function ban()
    {
        $get = $this->request->get();
        $productId = $this->request->vs(2);
        if($get['page']) {
            $page = '&page='.$get['page'];
        }
        $this->model->banProduct($productId);
        VSRedirect::to('product'.$page);
    }
    public function unban()
    {
        $get = $this->request->get();
        $productId = $this->request->vs(2);
        if($get['page']) {
            $page = '&page='.$get['page'];
        }
        $this->model->unbanProduct($productId);
        VSRedirect::to('product'.$page);
    }
}
