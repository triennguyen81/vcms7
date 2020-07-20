<?php
/**
 * Class VSProductModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once 'Trait/VSModel.php';
require_once __DIR__ . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSProductModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'products';
    protected $_primaryKey = 'products_id';
    protected $_fieldPrefix = 'products_';
    protected $_useCategory = true;

    protected $_tableCategoryObject = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    private $_tableObject = TABLE_PREFIX . 'products_objects';
    private $_prefixObject = 'products_objects_';

    /**
     * Get list of products by specified configuration of attributes and not added to parent product.
     *
     * @param int $productId - Parent Product Id.
     * @param array $attributeIds
     * @return void
     */
    public function getByConfiguration($productId, $attributeIds = []) {
        if(empty($attributeIds)) return [];

        $tableAttributeObject = TABLE_PREFIX.'attributes_objects';
        $prefixAttributeObject = 'attributes_objects_';

        $sql = 'SELECT p.* FROM '.$this->_tableName.' p
            RIGHT JOIN '.$tableAttributeObject.' ao
                ON ao.'.$prefixAttributeObject.'object_id = p.'.$this->_primaryKey.'
            WHERE ao.'.$prefixAttributeObject.'attribute_id IN ('.VSString::implode(',', $attributeIds).')
                AND ao.'.$prefixAttributeObject.'object_type = '.$this->doQuote('Product').'
                AND p.'.$this->_fieldPrefix.'type IN ('.VSProductType::VIRTUAL.','.VSProductType::SIMPLE.')
                AND p.'.$this->_primaryKey.' NOT IN (
                    SELECT '.$this->_prefixConfigurableProduct.'item_id FROM '.$this->_tableConfigurableProduct.'
                    WHERE '.$this->_prefixConfigurableProduct.'product_id = '.intval($productId).'
                )
            GROUP BY ao.'.$prefixAttributeObject.'object_id';
        $data = $this->query($sql);
        
        return $this->parseEntities($data);
    }

    public function countByKeyword($keyword = '')
    {
        return $this->count(
            '(' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%') . '
            OR ' . $this->_fieldPrefix . 'sku LIKE ' . $this->doQuote('%' . $keyword . '%') . ')
            AND ' . $this->_fieldPrefix . 'status = 1'
        );
    }

    /**
     * For product suggestion.
     * @param  string  $keyword
     * @param  string  $ignoreIds
     * @param  integer $limit
     * @return array - List of VSProductEntity
     */
    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $conditions = [];
        $conditions[] = '(' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%') . '
            OR ' . $this->_fieldPrefix . 'sku LIKE ' . $this->doQuote('%' . $keyword . '%') . ')';
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function updateQuantity($productId = 0, $quantity = 0)
    {
        if (empty($productId) || empty($quantity)) {
            return;
        }

        // Prevent product deleting
        try {
            $product = $this->getItem($productId);
            
            $newQuantity = $product->getQuantity() - $quantity;
            if($newQuantity < 0) $newQuantity = 0;

            $this->update([
                $this->_fieldPrefix . 'quantity' => $newQuantity,
            ], [
                $this->_primaryKey => $productId,
            ]);

            // Get tracking model
            $modelProductTracking = VSModel::load($this, 'Tracking');
            $modelProductTracking->increaseBought($product, $quantity);
        } catch (VSException $e) {return;}
    }

    public function importRow($id = 0, $data = [], $attributes = [], $attr = [])
    {
        if (empty($data)) {
            return;
        }

        $this->update($data, array(
            $this->_primaryKey => $id,
        ));

        if (empty($attr)) {
            return;
        }

        foreach ($attr as $key => $attrValue) {
            if (!isset($attributes[$key])) {
                continue;
            }

            $attribute = $attributes[$key];
            if (in_array($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                $attributeItem = $this->get(['attribute_items_id'], array(
                    'attribute_items_title' => $attrValue,
                ), '', TABLE_PREFIX . 'attribute_items');

                if (empty($attributeItem)) {
                    continue;
                }

                $attrValue = current(current($attributeItem));
            }

            $this->update(array(
                'attributes_objects_value' => $attrValue,
            ),
                array(
                    'attributes_objects_object_type' => 'Product',
                    'attributes_objects_object_id' => $id,
                    'attributes_objects_attribute_id' => $attribute->getId(),
                ),
                '', TABLE_PREFIX . 'attributes_objects'
            );
        }
    }

    public function export()
    {
        // Core fields
        $fields = ['id', 'title', 'sku', 'price', 'special_price', 'special_from', 'special_to', 'slug', 'title_tag', 'meta_keyword', 'meta_description'];
        // Attribute fields
        $aFields = ['orgin', 'brand', 'in_stock'];

        $sqlProduct = 'SELECT ' . VSDatabase::getColumnString($this->_fieldPrefix, $fields) . ' FROM ' . $this->_tableName;

        $dataProduct = $this->query($sqlProduct);

        $sqlAttributeValue = 'SELECT ao.' . VSDatabase::getColumnString('attributes_objects_', ['object_id', 'value']) . ',
                a.attributes_key, ai.attribute_items_title FROM ' . TABLE_PREFIX . 'attributes_objects ao
            LEFT JOIN ' . TABLE_PREFIX . 'attribute_items ai
            ON ai.attribute_items_id = ao.attributes_objects_value
            LEFT JOIN ' . TABLE_PREFIX . 'attributes a
            ON a.attributes_id = ao.attributes_objects_attribute_id
            WHERE ao.attributes_objects_object_type=' . $this->doQuote('Product') . '
            AND a.attributes_key IN (' . VSString::iadmplode(',', $aFields, '\'%s\'') . ')';
        $attributeValueData = $this->query($sqlAttributeValue);

        $products = [];
        foreach ($dataProduct as $row) {
            $products[$row['products_id']] = $row;
        }

        foreach ($attributeValueData as $row) {
            $value = $row['attribute_items_title'];
            if (empty($value)) {
                $value = $row['attributes_objects_value'];
            }

            $products[$row['attributes_objects_object_id']][$row['attributes_key']] = $value;
        }

        return $products;
    }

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
     * Remove list of product out of configuration of configurable product
     *
     * @param VSProductEntity $product - Configurable product
     * @param array $data
     * @return void
     */
    protected function _removeConfiguration(VSProductEntity $product, $data = [])
    {
        // If product is not configurable one or remove data is empty just return
        if(VSProductType::CONFIGURABLE != $product->getType()  || empty($data['configuration']) || empty($data['configuration']['remove_products'])) return;

        $productIds = $data['configuration']['remove_products'];
        $fieldPrefix = 'product_configurable_products_';
        $sql = 'DELETE FROM ' . TABLE_PREFIX . 'product_configurable_products
            WHERE ' . $fieldPrefix . 'product_id = ?
                AND '.$fieldPrefix.'item_id IN (' . VSString::implode(', ', $productIds) . ')';

        $result = $this->query($sql, [$product->getId()]);
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình xoá dữ liệu cấu hình', 'product_delete_configuration_error');
        }
    }

    /**
     * Remove child product from system.
     *
     * @param integer $productId
     * @return VSProductEntity
     * @throws VSException
     */
    public function removeConfigurationItem($productId = 0):VSProductEntity {
        // First delete the relationship to all of its parents
        $fieldPrefix = 'product_configurable_products_';
        $result = $this->massDelete(
            [ $fieldPrefix.'item_id' => $productId ], 
            TABLE_PREFIX . 'product_configurable_products'
        );

        if(false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xóa sản phẩm con khỏi hệ thống',
                'product_delete_configuration_item_error'
            );
        }

        // Simply delete it
        return $this->remove($productId);
    }
    /**
     * Remove a product. Override method of parent.
     * @param  integer $id - Product id.
     */
    public function remove($productId = 0)
    {
        if (empty($productId)) {
            throw new VSException(__METHOD__ . ' - Id is empty to remove product');
        }

        $product = parent::remove($productId);
        // Delete links of related products
        $this->removeObject('Product', $productId);

        // Delete category links
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelCategoryObject->removeObjects([ $product->getId() => $product ], 'Product');

        return $product;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }

    /**
     * Add new bundle options.
     * @param  integer $itemId - Bundaddtole product id.
     * @param  array  $data   - Data with bundle product options.
     */
    private function __addNewBundleOptions($itemId, $data = [])
    {
        // Just process this when there is new bundle option
        if (empty($data['option_new'])
            || $data['type'] != VSProductType::BUNDLE) {
            return;
        }

        // Loading bundle models
        $modelBundleOption = VSModel::load($this, 'Bundle/BundleOption');
        $modelBundleOptionItem = $modelBundleOption->getItemModel();

        $bundleOptionPrefix = 'product_bundle_options_';
        $bundleOptionprefixItem = 'product_bundle_items_';

        foreach ($data['option_new'] as $optionNewId) {
            $optionData['product_id'] = $itemId;

            // Ignore adding option if title is empty
            if (empty($data['option_new_title_' . $optionNewId])) {
                continue;
            }

            // Ignore adding option if bundle items is empty
            if (empty($data['option_item_' . $optionNewId])) {
                continue;
            }

            $optionData['title'] = $data['option_new_title_' . $optionNewId];
            $optionData['input_type'] = $data['option_new_input_type_' . $optionNewId];

            if (isset($data['option_new_require_' . $optionNewId])
                && $data['option_new_require_' . $optionNewId] == 'on') {
                $optionData['required'] = 1;
            } else {
                $optionData['required'] = 0;
            }

            if (isset($data['option_new_' . $optionNewId . '_default_item_id'])) {
                $optionData['default_id'] = $data['option_new_' . $optionNewId . '_default_item_id'];
            }

            $optionId = $modelBundleOption->add($optionData);

            // Add bundle items to option
            $productIds = [];
            $itemOrder = 0;
            foreach ($data['option_item_' . $optionNewId] as $optionItemId) {
                // Ignore duplicate product in option items
                if (in_array($optionItemId, $productIds)) {
                    continue;
                }

                $itemData['option_id'] = $optionId;
                $itemData['product_id'] = $optionItemId;
                $itemData['default_quantity'] = $data['option_item_' . $optionId . '_' . $optionItemId . '_default_quantity'];

                if (isset($data['option_item_' . $optionId . '_' . $optionItemId . '_user_define'])
                    && $data['option_item_' . $optionId . '_' . $optionItemId . '_user_define'] == 'on') {
                    $itemData['user_define'] = 1;
                } else {
                    $itemData['user_define'] = 0;
                }

                $itemData['order'] = $itemOrder;

                $modelBundleOptionItem->add($itemData);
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
    public function hasSKU($sku = '', $ignoreId = 0)
    {
        // Consider empty sku always existed
        if (empty($sku)) {
            return true;
        }

        $condition = $this->_fieldPrefix . 'sku=' . $this->doQuote($sku) .
        ' AND ' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        if (!empty($ignoreId)) {
            $ignoreId = intval($ignoreId);
            $condition .= ' AND ' . $this->_primaryKey . '<>' . $ignoreId;
        }

        return $this->count($condition) > 0;
    }

    private function __validateSku($sku = '', $ignoreId = 0)
    {
        if (empty($sku)) {
            throw new VSException('Mã sản phẩm rỗng', 'product_sku_empty');
        }

        if ($this->hasSKU($sku, $ignoreId)) {
            $sku .= VSString::randomText();
        }

        return $sku;
    }

    /**
     * Synchronize configurable price of child products.
     * @param  VSProductEntity $product - Parent product entity.
     */
    public function syncConfigurablePrice(VSProductEntity $product)
    {
        // Get list of children id
        $prefixItem = 'product_configurable_products_';

        $sql = 'SELECT ' . $prefixItem . 'item_id AS id FROM ' . TABLE_PREFIX . 'product_configurable_products ' .
        'WHERE ' . $prefixItem . 'product_id=' . $product->getId();
        $data = $this->query($sql);

        $ids = [];
        foreach ($data as $row) {
            $ids[] = $row['id'];
        }

        $sqlUpdate = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'price = ?,' .
        $this->_fieldPrefix . 'special_price = ?,' .
        $this->_fieldPrefix . 'special_from = ?,' .
        $this->_fieldPrefix . 'special_to = ? ' .
        'WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $ids) . ')';

        $result = $this->query($sqlUpdate, array(
            $product->getPrice(),
            $product->getSpecialPrice(),
            $product->getSpecialFrom(),
            $product->getSpecialTo(),
        ));

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - There was an error while synchronizing configurable price');
        }

        $userGroupPrice = $product->userGroupPrice();
        if (empty($userGroupPrice)) {
            return;
        }

        $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');
        $products = $this->getByIds($ids);

        foreach ($products as $configurationProduct) {
            $ugPrices = $modelUserGroupPrice->getByProduct($configurationProduct);
            foreach ($ugPrices as $ugPrice) {
                $userGroupPriceData = array(
                    'product_id' => $product->getId(),
                    'user_group_id' => 0,
                    'price' => $userGroupPrice->getPrice(),
                );

                if (false === $ugPrice) {
                    $modelUserGroupPrice->add($userGroupPriceData);
                    continue;
                }

                $modelUserGroupPrice->edit($ugPrice->getId(), $userGroupPriceData);
            }
        }
    }

    /**
     * Add a list of product as configuration to parent product
     *
     * @param int $productId - Id of parent product.
     * @param array $productIds - List id of chilren product.
     * @return void
     */
    public function addToConfiguration($productId, $productIds = []) {
        if(empty($productIds)) return;

        $productIds = VSArray::unique($productIds);
        // Start building mass insert query for configurable product & its items
        $prefixItem = 'product_configurable_products_';
        $dataProduct = [$prefixItem . 'product_id' => $productId];

        $arrValues = $arrBind = [];
        foreach ($productIds as $itemId) {
            $dataProduct[$prefixItem . 'item_id'] = intval($itemId);

            $arrValues = VSArray::merge(VSArray::values($dataProduct), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO ' . TABLE_PREFIX . 'product_configurable_products
            (' . VSDatabase::getColumnString('', VSArray::keys($dataProduct)) . ')
            VALUES ' . VSString::implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add products linked to configurable product error. SQL: ' . $insertSql);
        }
    }

    /**
     * Add virtual products to configurable product.
     * @param  integer $productId - Configurable product id.
     * @param  array  $data      - List of products as configurable attributes.
     * @return array - List of added products.
     */
    protected function _addConfiguration($productId, $data = [])
    {
        if ((isset($data['type']) && $data['type'] != VSProductType::CONFIGURABLE)
        || empty($data['configuration']) || empty($data['configuration']['group'])
        || empty($data['configuration']['products'])) {
            return;
        }

        // Creating products
        $productIds = [];
        foreach ($data['configuration']['products'] as $dataProduct) {
            // If product already existed just assign ids for later to add to configuration
            if(!empty($dataProduct['id'])) {
                $productIds[] = $dataProduct['id'];
                continue;
            }

            $dataProduct['lang'] = $data['lang'];
            $dataProduct['attribute_group_select'] = $data['configuration']['group'];
            $dataProduct['slug'] = VSPath::doSlug($dataProduct['title']);
            $dataProduct['type'] = VSProductType::SIMPLE;
            $dataProduct['visibility'] = !empty($dataProduct['visibility'])?$dataProduct['visibility']:VSProductVisibility::NOT_INDIVIDUALLY;
            $dataProduct['status'] = 1;
            $dataProduct['has_weight'] = 0;
            $dataProduct['weight'] = 0;
            $dataProduct['price'] = floatval($dataProduct['price']);
            $dataProduct['is_configuration'] = 1;

            $productIds[] = parent::add($dataProduct);
        }

        // Start building mass insert query for configurable product & attributes
        $prefixAttribute = 'product_configurable_attributes_';
        $dataAttribute = [$prefixAttribute . 'product_id' => $productId];

        $arrValues = $arrBind = [];
        foreach ($data['configuration']['attributes'] as $attributeId) {
            $dataAttribute[$prefixAttribute . 'attribute_id'] = intval($attributeId);

            $arrValues = VSArray::merge(VSArray::values($dataAttribute), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO ' . TABLE_PREFIX . 'product_configurable_attributes
            (' . VSDatabase::getColumnString('', VSArray::keys($dataAttribute)) . ')
            VALUES ' . VSString::implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add attribute linked to configurable product error. SQL: ' . $insertSql);
        }

        $this->addToConfiguration($productId, $productIds);

        return $productIds;
    }

    /**
     * Get unit id wheter unit value is unit id or just title.
     * Also auto create unit if not existed in database.
     * @param  string $unitValue
     * @return integer - Unit id
     */
    public function getUnitId($unitValue = '')
    {
        $modelUnit = VSModel::load($this, 'Unit');
        $unitValue = VSString::ucFirst($unitValue);

        if (intval($unitValue) > 0) {
            $unit = $modelUnit->getItem($unitValue);
            $unitId = $unit->getId();
        } else {
            // $unit value is a string
            $unit = $modelUnit->getByTitle($unitValue);
            if (false === $unit) {
                $unitId = $modelUnit->add(['title' => $unitValue]);
            } else {
                $unitId = $unit->getId();
            }

        }

        return $unitId;
    }

    /**
     * Add tags to product.
     * @param  integer $itemId - Product id to add.
     * @param  string  $tags   - Tag string separated by comma.
     * @author BabyWolf (Tony Nguyen)
     */
    private function __addTags($itemId = 0, $tags = [])
    {
        if (empty($itemId) && empty($tags)) {
            return;
        }

        // Adding tags
        $modelTag = VSModel::load('Tag');
        $modelTag->save($this, $itemId, $tags);
    }

    /**
     * Add a product.
     * @param  array $data - Product data.
     */
    public function add($data = [], $options = [])
    {
        // Auto set language with admin's current content language selection
        if(empty($data['lang'])) $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        // Product type switching
        if (isset($data['has_weight'])) {
            // Simple product has no weight must be converted to virtual product
            if ($data['type'] == VSProductType::SIMPLE
                && $data['has_weight'] == 0) {
                $data['type'] = VSProductType::VIRTUAL;
            }

            // Virtual product has weight must be converted to simple product
            if ($data['type'] == VSProductType::VIRTUAL
                && $data['has_weight'] == 1) {
                $data['type'] = VSProductType::SIMPLE;
            }
        }

        if(empty($data['has_weight'])) $data['weight'] = 0;
        else $data['weight'] = floatval($data['weight']);

        $data['price'] = floatval($data['price']);

        $data['sku'] = $this->__validateSku($data['sku']);
        if (!empty($data['unit'])) {
            $data['unit_id'] = $this->getUnitId($data['unit']);
        }

        $productId = parent::add($data, $options);

        if (!empty($data['product_tags'])) {
            $this->__addTags($productId, $data['product_tags']);
        }

        // Tier pricing
        if (VSSetting::s(VSRequest::vs(0) . '_use_tier_price', 0)) {
            $modelTierPrice = VSModel::load('Product', 'TierPrice/');
            $modelTierPrice->addToProduct($productId, $data);
        }

        // Product option processing
        if (!empty($data['options'])) {
            $modelOption = VSModel::load($this, 'Option/');
            $modelOption->updateByProductId($productId, $data['options']);
        }

        // Configurable product processing
        $this->_addConfiguration($productId, $data);
        // Bundle product processing
        // Add new bundle options & their items
        $this->__addNewBundleOptions($productId, $data);
        // Adding related product processing
        if (!empty($data['product_ids'])) {
            $this->addToObject('Product', $productId, $data['product_ids']);
        }

        // User price processing
        if (VSSetting::s('product_use_user_group_price', 0) == 1
            && !empty($data['user_group_price'])) {
            $userGroupPriceData = array(
                'product_id' => $productId,
                'user_group_id' => 0,
                'price' => $data['user_group_price']['price'],
            );
            $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');
            $modelUserGroupPrice->add($userGroupPriceData);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
            && !empty($data['article_ids'])) {
            $modelArticle = VSModel::load('Article');
            $modelArticle->addToObject('Product', $productId, $data['article_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_use_business', 0)
            && !empty($data['business_ids'])) {
            $modelBusiness = VSModel::load('Business');
            $modelBusiness->addToObject('Product', $productId, $data['business_ids']);
        }

        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $product = $this->getItem($productId);
            $modelLocation->addObject($product, $data['location']);
        }

        return $productId;
    }

    public function edit($productId = 0, $data = [], $options = [])
    {
        $data['sku'] = $this->__validateSku($data['sku'], $productId);

        if (!empty($data['unit'])) {
            $data['unit_id'] = $this->getUnitId($data['unit']);
        }

        $product = $this->getItem($productId);
        VSEvent::trigger('admin/product/beforeEdit', $product, $data);
        $product = parent::edit($product->getId(), $data, $options);

        if (!empty($data['product_tags'])) {
            $this->__addTags($productId, $data['product_tags']);
        }

        // Tier pricing
        if (VSSetting::s(VSRequest::vs(0) . '_use_tier_price', 0)) {
            $modelTierPrice = VSModel::load('Product', 'TierPrice/');
            $modelTierPrice->addToProduct($productId, $data);
        }

        // Product option processing
        if (!empty($data['options'])) {
            $modelOption = VSModel::load($this, 'Option/');
            $modelOption->updateByProductId($productId, $data['options']);
        }

        // Configurable product processing
        $this->_addConfiguration($productId, $data);
        $this->_removeConfiguration($product, $data);
        // Bundle product processing
        // Add new bundle options & their items
        $this->__addNewBundleOptions($productId, $data);
        // Adding related product processing
        if (!empty($data['product_ids'])) {
            $this->addToObject($this, $productId, $data['product_ids']);
        }
        
        if (VSSetting::s('product_use_user_group_price', 0) == 1 && !empty($data['user_group_price'])) {
            $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');

            $priceData = $data['user_group_price'];
            if (empty($priceData['id'])) {
                $userGroupPriceData = array(
                    'product_id' => $productId,
                    'user_group_id' => 0,
                    'price' => $data['user_group_price']['price'],
                );

                $modelUserGroupPrice->add($userGroupPriceData);
            } else {
                $modelUserGroupPrice->edit($priceData['id'], $priceData);
            }
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)
            && !empty($data['article_ids'])) {
            $modelArticle = VSModel::load('Article');
            $modelArticle->addToObject('Product', $productId, $data['article_ids']);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_use_business', 0)
            && !empty($data['business_ids'])) {
            $modelBusiness = VSModel::load('Business');
            $modelBusiness->addToObject('Product', $productId, $data['business_ids']);
        }

        // Location
        if (VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->addObject($product, $data['location']);
        }

        return $product;
    }

    /**
     * Delete related products with specified list of id of an object.
     * @param  mixed  $object     - String of object name or instance of object.
     * @param  integer $objectId   - Id of object that has related products.
     * @param  array   $productIds - List of related product's id to delete.
     * @return boolean             - Result of deleting.
     */
    public function deleteRelated($object = null, $objectId = 0, $productIds = [])
    {
        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);

        $sql = 'DELETE FROM ' . $this->_tableObject . ' ' .
        'WHERE ' . $this->_prefixObject . 'object_type=? ' .
        'AND ' . $this->_prefixObject . 'object_id=? ';

        if (!empty($productIds)) {
            $sql .= 'AND ' . $this->_prefixObject . 'product_id IN (' . VSString::implode(',', VSArray::parseInt($productIds)) . ')';
        }

        $result = $this->query($sql, [$moduleName, $objectId]);
        if (false === $result) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Deleting related products error. Query: ' . $sql);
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
    public function addToObject($object = null, $objectId = 0, $productIds = [])
    {
        // No need to do anything if there is no id.
        if (empty($productIds)) {
            return;
        }

        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object or item id is empty.');
        }

        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);
        if($moduleName == 'MarketplaceProduct') $moduleName = 'Product';
        // Start building mass insert query
        $data = [
            $this->_prefixObject . 'object_id' => $objectId,
            $this->_prefixObject . 'object_type' => $moduleName,
        ];

        $arrValues = $arrBind = [];
        foreach ($productIds as $productId) {
            $data[$this->_prefixObject . 'product_id'] = intval($productId);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_tableObject . ' ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Add object to product error. SQL: ' . $insertSql);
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
            throw new VSExeption(__METHOD__ . ' - Object or object id is empty');
        }
        $moduleName = VSModule::parseName($object);
        $objectId = intval($objectId);
        if($moduleName == 'MarketplaceProduct') $moduleName = 'Product';
        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableObject . ' o ' .
        'ON p.' . $this->_primaryKey . '=o.' . $this->_prefixObject . 'product_id ' .
        'WHERE ' . $this->_prefixObject . 'object_type=? ' .
        'AND ' . $this->_prefixObject . 'object_id=? ' .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql, [$moduleName, $objectId]);

        $products = $this->parseEntities($data);
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));
        return $products;
    }

    public function countByCategory($categoryId = 0)
    {
        if (empty($categoryId)) {
            VSDebug::logError('Count product by cateogry error: category id is empty.');
            return [];
        }

        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $sql = 'SELECT count(p.' . $this->_primaryKey . ') FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
        'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_categoryObjectPrefix . 'object_type=' . $this->doQuote('Product') . ' ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'category_id=' . intval($categoryId);

        $result = $this->query($sql);

        return $result[0][$this->_primaryKey];
    }

    public function getByCategory($categoryId = 0, $pageSize = '')
    {
        if (empty($categoryId)) {
            VSDebug::logError('Get product by cateogry error: category id is empty.');
            return [];
        }

        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
        'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->_categoryObjectPrefix . 'object_type=' . $this->doQuote('Product') . ' ' .
        'WHERE co.' . $this->_categoryObjectPrefix . 'category_id=' . intval($categoryId);

        if ($pageSize === '') {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        }

        $list = $this->getPagingByCustomSQL($sql, $pageSize);
        $data = [];

        foreach ($list as $k => $v) {
            $item = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()] = $item;
        }

        $modelCategoryObject->mapItems($data, $modelCategory->getByModule(VSRequest::vs(0)));

        return $data;
    }

    public function getItem($id = 0, $reload = false)
    {
        $item = parent::getItem($id, $reload);

        // Add bundle options
        if ($item->getType() == VSProductType::BUNDLE) {
            // Loading bundle models
            $modelBundleOption = VSModel::load($this, 'Bundle/BundleOption');
            $item->addBundleOptions($modelBundleOption->getByProductId($item->getId()));
        }
        // Add product options
        if ($item->getType() != VSProductType::GROUPED
            && VSSetting::s('product_use_option', 0)) {
            $modelOption = VSModel::load('Product', 'Option/');
            $item->addOptions($modelOption->getByProductId($item->getId()));
        }

        if (VSSetting::s('product_has_related_product', 0)) {
            $item->addRelatedProducts($this->getRelatedProducts($item, $item->getId()));
        }

        if ($item->getType() == VSProductType::CONFIGURABLE) {
            $this->loadConfigurableData($item);
        }

        // Get tier price
        if (VSSetting::s(VSRequest::vs(0) . '_use_tier_price', 0)) {
            $modelTierPrice = VSModel::load('Product', 'TierPrice/');
            $modelTierPrice->loadByProduct($item);
        }

        // Get user price
        if (VSSetting::s('product_use_user_group_price', 0)) {
            $modelUserGroupPrice = VSModel::load($this, 'UserGroupPrice');
            $prices = $modelUserGroupPrice->getByProduct($item);
            if ($prices !== false) {
                $item->addUserGroupPrices($prices);
            }
        }

        if (VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)) {
            $modelArticle = VSModel::load('Article');
            $articles = $modelArticle->getRelatedArticles('Product', $item->getId());
            $item->addArticles($articles);
        }

        if (VSSetting::s(VSRequest::vs(0) . '_use_business', 0)) {
            $modelBusiness = VSModel::load('Business');
            $businesses = $modelBusiness->loadByObject($item);
            VSFileHandler::requestFeatured('Business', VSArray::keys($businesses));
        }

        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->loadByObject($item);
        }

        // Unit
        if (!empty($item->getUnitId()) && VSSetting::s(VSRequest::vs(0) . '_unit', 0)) {
            $modelUnit = VSModel::load($this, 'Unit');
            $unit = $modelUnit->getItem($item->getUnitId());
            $item->setUnit($unit);
        }

        return $item;
    }

    /**
     * Get all products or with filters.
     * @param  array  $filters.
     * @return array - List of VSProductEntity.
     */
    public function getAll($filters = [])
    {
        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        /**
         * Build condition
         */
        $conditions = [];
        $conditions[] = 'p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        $isSearch = false;
        if (!empty($filters['search'])) {
            $conditions[] = $this->buildSearchString(['title', 'sku'], $filters['search']);
            $isSearch = true;
        }

        // Virtual filter
        $requestModule = VSRequest::vs(0);
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote($requestModule);
        }
        // Product type
        if (isset($filters['type']) && !empty($filters['type'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'type IN (' . VSString::implode(',', $filters['type']) . ')';
        }
        // Ignore ids
        if (isset($filters['ignore_ids']) && !empty($filters['ignore_ids'])) {
            $conditions[] = 'p.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }
        // Min price
        if (isset($filters['min_price']) && !empty($filters['min_price'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'price >= ' . $this->doQuote($filters['min_price']);
        }
        // Min quantity
        if (isset($filters['min_quantity']) && !empty($filters['min_quantity'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'quantity >= ' . $this->doQuote($filters['min_quantity']);
        }

        // Make configuration product default hidden
        if(empty($filters['configuration'])) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_configuration = 0';
        }

        // Simple filters
        if (isset($filters['simple'])) {
            foreach ($filters['simple'] as $field => $value) {
                if (is_int($value)) {
                    $value = intval($value);
                } else {
                    $value = $this->doQuote($value);
                }

                $conditions[] = 'p.' . $this->_fieldPrefix . $field . ' = ' . $value;
            }
        }

        // Category filter
        $joinSql = '';
        if (isset($filters['categories']) && !empty($filters['categories'])) {
            $categoryIds = VSArray::removeEmpty($filters['categories']);
            if (!empty($categoryIds)) {
                $joinSql .= 'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
                'ON co.' . $this->_categoryObjectPrefix . 'object_id=p.' . $this->_primaryKey;
                $conditions[] = 'co.' . $this->_categoryObjectPrefix . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($categoryIds)) . ')';
            }
        }

        // Sorting
        // Default sort
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = ' ORDER BY p.' . $this->_fieldPrefix . 'order DESC, p.' . $this->_primaryKey . ' DESC';
            if (!empty($filters['sort'])) {
                $orderString = '';
                foreach ($filters['sort'] as $field => $type) {
                    if ($this->_entity->hasField($field)) {
                        $orderString .= 'p.' . $this->_fieldPrefix . $field . ' ' . $type . ',';
                    }
                }

                if (!empty($orderString)) {
                    $order = ' ORDER BY ' . trim($orderString, ',');
                }
            }
        }

        $sql .= $joinSql . ' WHERE ' . VSString::implode(' AND ', $conditions) . $order;
        if (empty($filters['limit'])) {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        } else {
            $pageSize = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $pageSize, true);
        $products = $this->parseEntities($data);

        // Get categories
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $modelCategoryObject->mapItems($products, $modelCategory->getByModule('product'));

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
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');
        $langCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $totalRow = 0;
        $requestModule = VSRequest::vs(0);
        $arrayBind = [];

        if (empty($cate) && empty($property)) {
            $arrayBind[] = $langCode;
            $arrayBind[] = '%{$title}%';
            $arrayBind[] = '%{$title}%';
            $arrayBind[] = '%{$title}%';
            $arrayBind[] = '%{$title}%';
            $selectSql = 'SELECT * FROM ';
            $countSql = 'SELECT COUNT(' . $this->_primaryKey . ') as total FROM ';
            $searchSql = '`' . $this->_tableName . '` ' .
            'WHERE ' . $this->_fieldPrefix . 'lang = ? ' .
            'AND (MATCH (' . $this->_fieldPrefix . 'title,' . $this->_fieldPrefix . 'sku) ' .
            'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
            'OR ' . $this->_fieldPrefix . 'title LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'intro LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'sku LIKE ?) ';
        } elseif (empty($property)) {
            $arrayBind[] = 'Product';
            $arrayBind[] = $langCode;
            $selectSql = 'SELECT p.* FROM ';
            $countSql = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql = $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
            'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
            'AND co.' . $this->_categoryObjectPrefix . 'object_type = ? ' .
            'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (empty($title)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->_categoryObjectPrefix . 'category_id = ? ';
            } else {
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'sku) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'sku LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ' .
                'AND co.' . $this->_categoryObjectPrefix . 'category_id = ? ';
            }
        } else {
            $arrayBind[] = 'Product';
            $selectSql = 'SELECT p.* FROM ';
            $countSql = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql = $this->_tableName . ' p ';

            if (!empty($cate)) {
                $arrayBind[] = 'Product';
                $searchSql .= 'LEFT JOIN ' . $this->_tableCategoryObject . ' co ' .
                'ON co.' . $this->_categoryObjectPrefix . 'object_id = p.' . $this->_primaryKey . ' ' .
                'AND co.' . $this->_categoryObjectPrefix . 'object_type = ? ';
            }

            $arrayBind[] = $langCode;
            $searchSql .= 'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (!empty($title)) {
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $arrayBind[] = '%{$title}%';
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'sku LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ';
            }

            $arrayBind[] = intval($property);

            if (!empty($cate)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->_categoryObjectPrefix . 'category_id = ? ';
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
                $totalRow = $countResult[0]['total'];
                // Reset naughty start row
                if ($startRow > $totalRow) {
                    $startRow = $totalRow - $pageSize;
                }

                if ($startRow < 0) {
                    $startRow = 0;
                }
                // Setting start row and limit record set
                $searchSql .= ' LIMIT {$startRow},{$pageSize}';
                // Build paging
                $paging = VSPaging::getInstance();
                $this->_pagingElements = $paging->build($totalRow, $pageSize);
            }
        }

        $results = $this->query($selectSql . $searchSql, $arrayBind);
        $data = array(
            'list' => [],
            'total' => $totalRow,
        );

        foreach ($results as $k => $v) {
            $data['list'][$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        $modelCategoryObject->mapItems($data['list'], $modelCategory->getByModule($requestModule));

        return $data;
    }
    public function approveProduct($id){
        return $this->updateField($id,'is_approved',VSProductModerate::APPROVED);
    }
    public function disapproveProduct($id){
        return $this->updateField($id,'is_approved',VSProductModerate::AWAITING);
    }
    public function banProduct($id){
        return $this->updateField($id,'is_approved',VSProductModerate::BANNED);
    }
    public function unbanProduct($id){
        return $this->updateField($id,'is_approved',VSProductModerate::APPROVED);
    }
    public function increaseBought($item,$quantity){
        return $this->updateField($item->getId(),'bought',$item->getBought()+$quantity);
    }
    use VSProductModelTrait;
}
