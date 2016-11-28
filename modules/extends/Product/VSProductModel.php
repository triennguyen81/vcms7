<?php
/**
 * Class VSProductModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . "Type" . DS . "VSLoader" . PHP_EXT;

class VSProductModel extends VSModelBackend
{
    private static $__instance   = null;
    protected $_tableName        = TABLE_PREFIX . 'products';
    protected $_primaryKey       = 'products_id';
    protected $_fieldPrefix      = 'products_';
    protected $_entityHasParents = true;

    protected $_tableCategoryObject  = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = "categories_objects_";

    private $__tableObject  = TABLE_PREFIX . 'products_objects';
    private $__objectPrefix = 'products_objects_';
    private $__data         = array();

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

    /**
     * Remove a product. Override method of parent.
     * @param  integer $id - Product id.
     */
    public function remove($id = 0)
    {
        if (empty($id)) {
            throw new VSException(__METHOD__ . " - Id is empty to remove product");
        }

        $this->start();
        parent::setNoCommit();

        parent::remove($id);
        // Delete related products
        $this->removeObject('Product', $id);
        // Delete attributes
        if (VSModule::checkInstall("Attribute")) {
            $modelAttribute = VSModel::getInstance()->load('Attribute');
            $modelAttribute->removeObject($this, $id);
            $modelAttributeGroup = VSModel::getInstance()->load($modelAttribute, "Group");
            $modelAttributeGroup->removeObject($this, $id);
        }

        $this->end();
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
    private function __getJoinOnObjects()
    {
        return $this->_tableName . '.' . $this->_primaryKey . '=' . $this->__tableObject . '.' . $this->__objectPrefix . $this->_primaryKey;
    }

    private function __addOptions($itemId = 0, $data = array())
    {
        if (empty($data['product_option_new']) || empty($itemId)) {
            return;
        }

        // Loading bundle models
        $optionModel = VSModel::getInstance()->load($this, 'Option/');
        $optionModel->setNoCommit();
        $optionItemModel = $optionModel->getItemModel();
        $optionItemModel->setNoCommit();

        $optionPrefix     = "product_options_";
        $optionItemPrefix = "product_option_items_";

        foreach ($data['product_option_new'] as $optionNewId) {
            $optionData[$optionPrefix . 'product_id'] = $itemId;

            // Ignore adding option if title is empty
            if (empty($data['product_option_new_title_' . $optionNewId])) {
                continue;
            }

            // Ignore adding option if bundle items is empty
            if (empty($data['product_option_new_item_' . $optionNewId])) {
                continue;
            }

            $optionData[$optionPrefix . 'title'] = $data['product_option_new_title_' . $optionNewId];
            $optionData[$optionPrefix . 'type']  = $data['product_option_new_input_type_' . $optionNewId];

            if (isset($data['product_option_new_require_' . $optionNewId])
                && $data['product_option_new_require_' . $optionNewId] == "on") {
                $optionData[$optionPrefix . 'required'] = 1;
            } else {
                $optionData[$optionPrefix . 'required'] = 0;
            }

            $optionId = $optionModel->add($optionData);

            // Add bundle items to option
            $productIds = array();
            $itemOrder  = 0;
            foreach ($data['product_option_new_item_' . $optionNewId] as $optionItemId) {
                // Ignore duplicate product in option items
                $itemData[$optionItemPrefix . 'option_id']  = $optionId;
                $itemData[$optionItemPrefix . 'price']      = $data['product_option_new_item_price_' . $optionNewId . '_' . $optionItemId];
                $itemData[$optionItemPrefix . 'price_type'] = $data['product_option_new_item_price_type_' . $optionNewId . '_' . $optionItemId];
                $itemData[$optionItemPrefix . 'sku']        = $data['product_option_new_item_sku_' . $optionNewId . '_' . $optionItemId];
                $itemData[$optionItemPrefix . 'order']      = $itemOrder;

                $itemData[$optionItemPrefix . 'group'] = VSProductOptionInputType::GROUP[$optionData[$optionPrefix . 'type']];
                switch ($itemData[$optionItemPrefix . 'group']) {
                    case 'text':
                        $itemData['max_characters'] = $data['product_option_new_item_max_characters_' . $optionNewId . '_' . $optionItemId];
                        break;
                    case 'file':
                        $itemData['allowed_extensions'] = $data['product_option_new_item_extensions_' . $optionNewId . '_' . $optionItemId];
                        $itemData['max_width']          = $data['product_option_new_item_width_' . $optionNewId . '_' . $optionItemId];
                        $itemData['max_height']         = $data['product_option_new_item_height_' . $optionNewId . '_' . $optionItemId];
                        break;
                    case 'select':
                        $itemData['title'] = $data['product_option_new_item_title_' . $optionNewId . '_' . $optionItemId];
                        break;
                }

                $optionItemModel->add($itemData);
                $itemOrder++;
            }
        }
    }

    private function __addNewBundleOptions($itemId, $data = array())
    {
        // Just process this when there is new bundle option
        if (empty($data['option_new'])
            || $data[$this->_fieldPrefix . 'type'] != VSProductType::BUNDLE) {
            return;
        }

        // Loading bundle models
        $bundleOptionModel = VSModel::getInstance()->load($this, 'Bundle/BundleOption');
        $bundleOptionModel->setNoCommit();
        $bundleOptionItemModel = $bundleOptionModel->getItemModel();
        $bundleOptionItemModel->setNoCommit();

        $bundleOptionPrefix     = "product_bundle_options_";
        $bundleOptionItemPrefix = "product_bundle_items_";

        foreach ($data['option_new'] as $optionNewId) {
            $optionData[$bundleOptionPrefix . 'product_id'] = $itemId;

            // Ignore adding option if title is empty
            if (empty($data['option_new_title_' . $optionNewId])) {
                continue;
            }

            // Ignore adding option if bundle items is empty
            if (empty($data['option_item_' . $optionNewId])) {
                continue;
            }

            $optionData[$bundleOptionPrefix . 'title']      = $data['option_new_title_' . $optionNewId];
            $optionData[$bundleOptionPrefix . 'input_type'] = $data['option_new_input_type_' . $optionNewId];

            if (isset($data['option_new_require_' . $optionNewId])
                && $data['option_new_require_' . $optionNewId] == "on") {
                $optionData[$bundleOptionPrefix . 'required'] = 1;
            } else {
                $optionData[$bundleOptionPrefix . 'required'] = 0;
            }

            if (isset($data['option_new_' . $optionNewId . '_default_item_id'])) {
                $optionData[$bundleOptionPrefix . 'default_id'] = $data['option_new_' . $optionNewId . '_default_item_id'];
            }

            $optionId = $bundleOptionModel->add($optionData);

            // Add bundle items to option
            $productIds = array();
            $itemOrder  = 0;
            foreach ($data['option_item_' . $optionNewId] as $optionItemId) {
                // Ignore duplicate product in option items
                if (in_array($optionItemId, $productIds)) {
                    continue;
                }

                $itemData[$bundleOptionItemPrefix . 'option_id']        = $optionId;
                $itemData[$bundleOptionItemPrefix . 'product_id']       = $optionItemId;
                $itemData[$bundleOptionItemPrefix . 'default_quantity'] = $data['option_item_' . $optionId . '_' . $optionItemId . '_default_quantity'];

                if (isset($data['option_item_' . $optionId . '_' . $optionItemId . '_user_define'])
                    && $data['option_item_' . $optionId . '_' . $optionItemId . '_user_define'] == "on") {
                    $itemData[$bundleOptionItemPrefix . 'user_define'] = 1;
                } else {
                    $itemData[$bundleOptionItemPrefix . 'user_define'] = 0;
                }

                $itemData[$bundleOptionItemPrefix . 'order'] = $itemOrder;

                $bundleOptionItemModel->add($itemData);
                $productIds[] = $optionItemId;
                $itemOrder++;
            }
        }
    }

    /**
     * Check if sku existed.
     * @param  string  $sku
     * @param  integer $ignoreId - Product id ignore checking, use for edit.
     * @return boolean
     */
    public function hasSKU($sku = "", $ignoreId = 0) {
        // Consider empty sku always existed
        if(empty($sku)) return true;

        $condition = $this->_fieldPrefix . "sku=" . $this->doQuote($sku);

        if (!empty($ignoreId)) {
            $ignoreId = intval($ignoreId);
            $condition .= " AND " . $this->_primaryKey . "<>" . $ignoreId;
        }

        $count = $this->count($condition);

        if($count > 0) return true;

        return false;
    }

    private function __validateSku($sku = "", $ignoreId = 0)
    {
        if (empty($sku)) {
            throw new VSException("Mã sản phẩm rỗng", 'product_sku_empty');
        }


        if ($this->hasSKU($sku,$ignoreId)) {
            return $sku . "-1";
        }

        return $sku;
    }

    private function __saveAttribute($productId = 0, $data = array())
    {
        // No need any other process if Attribute module is not installed
        if (!VSModule::checkInstall('Attribute')) {
            return;
        }

        // No need to save attribute in this case
        if (empty($data['attribute_group_select'])) {
            return;
        }

        $product = $this->getItem($productId);

        $attributeGroupId    = $data['attribute_group_select'];
        $attributeModel      = VSModel::getInstance()->load('Attribute');
        $attributeGroupModel = VSModel::getInstance()->load($attributeModel, 'AttributeGroup');
        $attributeItemModel  = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        // Link product to group
        $attributeGroupModel->addObject($attributeGroupId, $product);
        // Get attributes of selected group
        $attributes      = $attributeModel->getByGroupId($attributeGroupId);
        $attributeValues = array();

        foreach ($attributes as $attribute) {
            if (empty($data['attribute_' . $attribute->getId()])) {
                continue;
            }

            $attributeValues[$attribute->getId()] = $data['attribute_' . $attribute->getId()];
            // Commented by Tony Nguyen, this will make zero value not updated
            // if (empty($postAttr)) {
            //     continue;
            // }

            // if (!is_array($postAttr)) {
            //     $listValues[$attr->getId()] = VSValidate::filterHTML($postAttr);
            // }

            // if (!empty($postAttr) && is_array($postAttr)) {
            //     $listItems = array_merge($listItems, $postAttr);
            // }

            // foreach ($attribute->getListItems() as $item) {
            //     $listItemValues[$item->getId()] = VSRequest::post("attribute_item_{$item->getId()}");
            // }
        }

        $attributeModel->addObjectValues($product, null, $attributeValues);

        // if (!empty($listValues)) {
        //     $attributeModel->addValuesObject($this, $productId, $listValues);
        // }
        //
        // $attributeItemModel->addDataObject($this, $productId, $listItems, $listItemValues);
    }

    /**
     * Add a product.
     * @param  array $data - Product data.
     */
    public function add($data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        $data[$this->_fieldPrefix . 'lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        // Simple product has no weight must be converted to virtual product
        if ($data[$this->_fieldPrefix . 'type'] == VSProductType::SIMPLE
            && $data[$this->_fieldPrefix . 'has_weight'] == 0) {
            $data[$this->_fieldPrefix . 'type'] = VSProductType::VIRTUAL;
        }

        // Virtual product has weight must be converted to simple product
        if ($data[$this->_fieldPrefix . 'type'] == VSProductType::VIRTUAL
            && $data[$this->_fieldPrefix . 'has_weight'] == 1) {
            $data[$this->_fieldPrefix . 'type'] = VSProductType::SIMPLE;
        }

        $data[$this->_fieldPrefix . 'sku'] = $this->__validateSku($data[$this->_fieldPrefix . 'sku']);
        $productId                         = parent::add($data);

        // Product option processing
        $this->__addOptions($productId, $data);
        // Bundle product processing
        // Add new bundle options & their items
        $this->__addNewBundleOptions($productId, $data);
        // Adding related product processing
        if (!empty($data['related_product_ids'])) {
            $this->addToObjects($this, $productId, $data['related_product_ids']);
        }

        // Saving attributes process
        $this->__saveAttribute($productId, $data);

        $this->end();

        return $productId;
    }

    public function edit($id = 0, $data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        $data[$this->_fieldPrefix . 'sku'] = $this->__validateSku($data[$this->_fieldPrefix . 'sku'], $id);
        parent::edit($id, $data);

        // Product option processing
        $this->__addOptions($id, $data);
        // Bundle product processing
        // Add new bundle options & their items
        $this->__addNewBundleOptions($id, $data);

        $this->__saveAttribute($id, $data);

        $this->end();

        return true;
    }

    /**
     * Delete related products with specified list of id of an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId   - Id of object.
     * @param  array   $productIds - List of product id to delete.
     * @return boolean             - Result of deleting.
     */
    public function deleteRelated($object = null, $objectId = 0, $productIds = array())
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . " - Object or object id is empty");
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        $sql = "DELETE FROM " . $this->__tableObject . " " .
        "WHERE " . $this->__objectPrefix . "object_type=? " .
        "AND " . $this->__objectPrefix . "object_id=? ";

        if (!empty($productIds)) {
            $sql .= "AND " . $this->__objectPrefix . "product_id IN (" . VSString::implode(",", $productIds) . ")";
        }

        $result = $this->query($sql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Deleting related products error. Query: " . $sql);
        }

        return true;
    }

    /**
     * Delete an object that have related products.
     * @param  mixed $object         - String of object name or object instance.
     * @param  integer $objectId       - Id of object.
     * @param  array  $productIds - Id of products.
     * @return boolean                - Deleting result.
     */
    public function removeObject($object = null, $objectId = 0)
    {
        $this->deleteRelated($object, $objectId);
    }

    /**
     * Add list of products to an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $itemId     - Object id.
     * @param  array   $productIds - List id of products.
     */
    public function addToObjects($object = null, $objectId = 0, $productIds = array())
    {
        // No need to do anything if there is no id.
        if (empty($productIds)) {
            return;
        }

        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . " - Object or item id is empty.");
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        // Beginning transaction
        $this->start();

        // Start building mass insert query
        $data = array(
            $this->__objectPrefix . 'object_id'   => $objectId,
            $this->__objectPrefix . 'object_type' => $moduleName,
        );

        $arrValues = $arrBind = array();
        foreach ($productIds as $productId) {
            $data[$this->__objectPrefix . 'product_id'] = intval($productId);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->__tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Add object to product error. SQL: " . $insertSql);
        }

        if ($this->_noCommit === false) {
            $this->end();
        }

        return true;
    }

    /**
     * Get related products of an object.
     * @param  integer $productId - Id of object.
     * @return array             - List of VSProductEntity.
     */
    public function getRelatedProducts($object = null, $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            throw new VSExeption(__METHOD__ . " - Object or object id is empty");
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        $sql = "SELECT p.* FROM " . $this->_tableName . " p " .
        "LEFT JOIN " . $this->__tableObject . " o " .
        "ON p." . $this->_primaryKey . "=o." . $this->__objectPrefix . "product_id " .
        "WHERE " . $this->__objectPrefix . "object_type=? " .
        "AND " . $this->__objectPrefix . "object_id=? " .
        "ORDER BY " . $this->_fieldPrefix . "order DESC," . $this->_primaryKey . " DESC";

        $data = $this->query($sql, array($moduleName, $objectId));

        $products = array();
        foreach ($data as $row) {
            $product                     = clone $this->_entity->init($row);
            $products[$product->getId()] = $product;
        }
        $this->_items += $products;

        return $products;
    }

    public function getByObject($object, $itemId)
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Get product by object error: object or itemId is empty.');
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->__tableObject . ' ON ' . $this->__getJoinOnObjects() . ' ' .
        'WHERE ' . $this->__objectPrefix . 'object_type = ? ' .
        'AND ' . $this->__objectPrefix . 'item_id = ? ' .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $list = $this->query($joinSql, array($moduleName, $itemId));
        $data = array();

        foreach ($list as $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }

    public function countByCategory($categoryId = 0)
    {
        if (empty($categoryId)) {
            VSDebug::logError('Count product by cateogry error: category id is empty.');
            return array();
        }

        $modelCategory       = VSModel::getInstance()->load('Category');
        $modelCategoryObject = VSModel::getInstance()->load($modelCategory, "Object");

        $sql = 'SELECT count(p.' . $this->_primaryKey . ') FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
        'ON co.' . $this->_categoryObjectPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_categoryObjectPrefix . 'object_type=' . $this->doQuote('Product') . ' ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'categories_id=' . intval($categoryId);

        $result = $this->query($sql);

        return $result[0][$this->_primaryKey];
    }

    public function getByCategory($categoryId = 0, $pageSize = '')
    {
        if (empty($categoryId)) {
            VSDebug::logError('Get product by cateogry error: category id is empty.');
            return array();
        }

        $modelCategory       = VSModel::getInstance()->load('Category');
        $modelCategoryObject = VSModel::getInstance()->load($modelCategory, "Object");

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
        'ON co.' . $this->_categoryObjectPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_categoryObjectPrefix . 'object_type=' . $this->doQuote('Product') . ' ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'categories_id=' . intval($categoryId);

        if ($pageSize === '') {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        }

        $list = $this->getPagingByCustomSQL($sql, $pageSize);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        $modelCategoryObject->loadCategoriesForItems($data, $modelCategory->getModuleCategories(VSRequest::vs(0)));

        return $data;
    }

    public function getItem($id = 0, $reload = false)
    {
        if (isset($this->_items[$id])) {
            return $this->_items[$id];
        }

        $item = parent::getItem($id, $reload);

        // Add bundle options
        if ($item->getType() == VSProductType::BUNDLE) {
            // Loading bundle models
            $bundleOptionModel = VSModel::getInstance()->load($this, 'Bundle/BundleOption');
            $item->addBundleOptions($bundleOptionModel->getByProductId($item->getId()));
        }
        // Add product options
        if ($item->getType() != VSProductType::GROUPED) {
            $optionModel = VSModel::getInstance()->load($this, 'Option/');
            $item->addOptions($optionModel->getByProductId($item->getId()));
        }

        $item->addRelatedProducts($this->getRelatedProducts($this, $item->getId()));

        return $item;
    }

    /**
     * Get all products or with filters.
     * @param  array  $dataFilter.
     * @return array - List of VSProductEntity.
     */
    public function getAll($dataFilter = array())
    {
        $sql = "SELECT p.* FROM " . $this->_tableName . " p ";
        /**
         * Build condition
         */
        $condition   = array();
        $condition[] = "p." . $this->_fieldPrefix . "lang=" . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        if(isset($dataFilter['search']) && !empty($dataFilter['search'])) {
            $condition[] = "MATCH(p.".$this->_fieldPrefix."title,p.".$this->_fieldPrefix."sku) ".
                "AGAINST(".$this->doQuote($dataFilter['search'])." IN NATURAL LANGUAGE MODE)";
        }

        // Virtual filter
        $requestModule = VSRequest::vs(0);
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $condition[] = "p." . $this->_fieldPrefix . "virtual = " . $this->doQuote($requestModule);
        }
        // Product type
        if (isset($dataFilter['type']) && !empty($dataFilter['type'])) {
            $condition[] = "p." . $this->_fieldPrefix . "type IN (" . VSString::implode(",", $dataFilter['type']) . ")";
        }
        // Ignore ids
        if (isset($dataFilter['ignore_ids']) && !empty($dataFilter['ignore_ids'])) {
            $condition[] = "p." . $this->_primaryKey . " NOT IN(" . VSString::implode(",", $dataFilter['ignore_ids']) . ")";
        }
        // Min price
        if(isset($dataFilter['min_price']) && !empty($dataFilter['min_price'])) {
            $condition[] = "p.".$this->_fieldPrefix."price >= ".$this->doQuote($dataFilter['min_price']);
        }
        // Min quantity
        if(isset($dataFilter['min_quantity']) && !empty($dataFilter['min_quantity'])) {
            $condition[] = "p.".$this->_fieldPrefix."quantity >= ".$this->doQuote($dataFilter['min_quantity']);
        }
        // Category filter
        $joinSql = "";
        if(isset($dataFilter['categories']) && !empty($dataFilter['categories'])) {
            $categoryIds = VSArray::removeEmpty($dataFilter['categories']);
            if(!empty($categoryIds)) {
                $joinSql .= "LEFT JOIN ".$this->_tableCategoryObject." co ".
                    "ON co.".$this->_categoryObjectPrefix."item_id=p.".$this->_primaryKey;
                $condition[] = "co.".$this->_categoryObjectPrefix."categories_id IN (".VSString::implode(",",$categoryIds).")";
            }
        }

        // Sorting
        // Default sort
        $order = "p." . $this->_fieldPrefix . "order DESC, p." . $this->_primaryKey . " DESC";
        if (!empty($dataFilter['sort'])) {
            $orderString = "";
            foreach ($dataFilter['sort'] as $field => $type) {
                if ($this->_entity->hasField($field)) {
                    $orderString .= "p." . $this->_fieldPrefix . $field . " " . $type . ",";
                }
            }

            if (!empty($orderString)) {
                $order = trim($orderString, ",");
            }
        }

        $sql .= $joinSql." WHERE " . VSString::implode(" AND ", $condition) . " ORDER BY " . $order;
        if (empty($dataFilter['limit'])) {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        } else {
            $pageSize = $dataFilter['limit'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $pageSize);
        $products = $this->parseEntities($data);

        // Get categories
        $modelCategory       = VSModel::getInstance()->load('Category');
        $modelCategoryObject = VSModel::getInstance()->load($modelCategory, "Object");
        $modelCategoryObject->loadCategoriesForItems($products, $modelCategory->getModuleCategories('product'));

        return $products;
    }

    public function searchAdvanced($title, $cate, $property, $noLimit = false)
    {
        if (strlen($title) < 3 && empty($cate) && empty($property)) {
            throw new VSException(
                'Từ khoá tìm kiếm phải có ít nhất 3 ký tự',
                'product_search_keyword_length_error'
            );
        }

        // Get categories
        $modelCategory       = VSModel::getInstance()->load('Category');
        $modelCategoryObject = VSModel::getInstance()->load($modelCategory, 'Object');
        $langCode            = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $totalRow            = 0;
        $requestModule       = VSRequest::vs(0);
        $arrayBind           = array();

        if (empty($cate) && empty($property)) {
            $arrayBind[] = $langCode;
            $arrayBind[] = "%{$title}%";
            $arrayBind[] = "%{$title}%";
            $arrayBind[] = "%{$title}%";
            $arrayBind[] = "%{$title}%";
            $selectSql   = 'SELECT * FROM ';
            $countSql    = 'SELECT COUNT(' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = '`' . $this->_tableName . '` ' .
            'WHERE ' . $this->_fieldPrefix . 'lang = ? ' .
            'AND (MATCH (' . $this->_fieldPrefix . 'title,' . $this->_fieldPrefix . 'sku) ' .
            'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
            'OR ' . $this->_fieldPrefix . 'title LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'intro LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'sku LIKE ?) ';
        } elseif (empty($property)) {
            $arrayBind[] = 'Product';
            $arrayBind[] = $langCode;
            $selectSql   = 'SELECT p.* FROM ';
            $countSql    = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
            'ON co.' . $this->_categoryObjectPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
            'AND co.' . $this->_categoryObjectPrefix . 'object_type = ? ' .
            'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (empty($title)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->_categoryObjectPrefix . 'categories_id = ? ';
            } else {
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'sku) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'sku LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ' .
                'AND co.' . $this->_categoryObjectPrefix . 'categories_id = ? ';
            }
        } else {
            $arrayBind[] = 'Product';
            $selectSql   = 'SELECT p.* FROM ';
            $countSql    = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = $this->_tableName . ' p ';

            if (!empty($cate)) {
                $arrayBind[] = 'Product';
                $searchSql .= 'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
                'ON co.' . $this->_categoryObjectPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
                'AND co.' . $this->_categoryObjectPrefix . 'object_type = ? ';
            }

            $arrayBind[] = $langCode;
            $searchSql .= 'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (!empty($title)) {
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'sku LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ';
            }

            $arrayBind[] = intval($property);

            if (!empty($cate)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->_categoryObjectPrefix . 'categories_id = ? ';
            }
        }

        if ($this->_entity->hasField('virtual')) {
            $arrayBind[] = VSRequest::vs(0);
            $searchSql .= 'AND ' . $this->_fieldPrefix . 'virtual = ? ';
        }

        $searchSql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        if (!$noLimit) {
            // Identify start row
            if ($pageSize = VSSetting::s(VSRequest::vs(0) . '_default_pagesize', 15)) {
                $currentPage = intval(VSRequest::get('page'));
                if ($currentPage < 1) {
                    $currentPage = 1;
                }

                $startRow = ($currentPage - 1) * $pageSize;
                // Counting results
                $countResult = $this->query($countSql . $searchSql, $arrayBind);
                $totalRow    = $countResult[0]['total'];
                // Reset naughty start row
                if ($startRow > $totalRow) {
                    $startRow = $totalRow - $pageSize;
                }

                if ($startRow < 0) {
                    $startRow = 0;
                }
                // Setting start row and limit record set
                $searchSql .= " LIMIT {$startRow},{$pageSize}";
                // Build paging
                $paging                = VSPaging::getInstance();
                $this->_pagingElements = $paging->build($totalRow, $pageSize);
            }
        }

        $results = $this->query($selectSql . $searchSql, $arrayBind);
        $data    = array(
            'list'  => array(),
            'total' => $totalRow,
        );

        foreach ($results as $k => $v) {
            $data['list'][$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        $modelCategoryObject->loadCategoriesForItems($data['list'], $modelCategory->getModuleCategories($requestModule));

        return $data;
    }
}
