<?php
/**
 * Trait VSProductModelTrait
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

trait VSProductModelTrait {
    protected $_tableConfigurableAttributeGroup = TABLE_PREFIX.'product_configurable_attribute_group';
    protected $_prefixConfigurableAttributeGroup = 'product_configurable_attribute_group_';

    protected $_tableConfigurableAttribute = TABLE_PREFIX.'product_configurable_attributes';
    protected $_prefixConfigurableAttribute = 'product_configurable_attributes_';

    protected $_tableConfigurableProduct = TABLE_PREFIX.'product_configurable_products';
    protected $_prefixConfigurableProduct = 'product_configurable_products_';

    /**
     * Get list of products by specified attributes.
     *
     * @param VSAttributeGroupEntity $attributeGroup
     * @param array $attributes - Optional. If specified products will be filtered by attributes.
     * @return array
     */
    public function getByAttributeGroup(VSAttributeGroupEntity $attributeGroup, $attributes = []):?array {
        $tableAttributeGroupObject = TABLE_PREFIX.'attribute_groups_objects';
        $prefixAttributeGroupObject = 'attribute_groups_objects_';

        $sql = 'SELECT p.* FROM '.$tableAttributeGroupObject.' tgo
            LEFT JOIN '.$this->_tableName.' p
                ON tgo.'.$prefixAttributeGroupObject.'object_id = p.'.$this->_primaryKey.'
            WHERE 
                tgo.'.$prefixAttributeGroupObject.'object_type = '.$this->doQuote('Product').'
                AND tgo.'.$prefixAttributeGroupObject.'group_id = '.$attributeGroup->getId().'
                AND tgo.'.$prefixAttributeGroupObject.'object_id != 0
            ORDER BY '.$this->_primaryKey.' DESC';
        $data = $this->getPagingByCustomSQL($sql, 30, true);
        
        return $this->parseEntities($data);
    }

    /**
     * Get parent product by specified configuration item.
     *
     * @param VSProductEntity $product
     * @return VSProductEntity|null
     */
    public function getParentByConfigurationItem(VSProductEntity $product):?VSProductEntity {
        $sql = 'SELECT p.* FROM '.$this->_tableName.' p
            LEFT JOIN '.$this->_tableConfigurableProduct.' cp
                ON cp.'.$this->_prefixConfigurableProduct.'product_id = p.'.$this->_primaryKey.'
            WHERE cp.'.$this->_prefixConfigurableProduct.'item_id = '.$product->getId().'
            ORDER BY p.'.$this->_primaryKey.' ASC
            LIMIT 0,1';
        $data = $this->query($sql);

        if(empty($data)) return null;

        return $this->parseEntity(VSArray::first($data));
    }

    /**
     * Load configurable data to a configurable product.
     * @param  VSEntity $product
     * @return array - List of configuration products.
     */
    public function loadConfigurableData(VSEntity $product) {
        if($product->getType() != VSProductType::CONFIGURABLE) return;

        $modelAttribute = VSModel::load('Attribute');
        $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');

        // Load selected group for configuration
        $tableAttributeGroup = TABLE_PREFIX.'attribute_groups';
        $prefixAttributeGroup = 'attribute_groups_';
        $sql = 'SELECT g.* FROM '.$this->_tableConfigurableAttributeGroup.' pg
            LEFT JOIN '.$tableAttributeGroup.' g
                ON g.'.$prefixAttributeGroup.'id = pg.'.$this->_prefixConfigurableAttributeGroup.'group_id
            WHERE '.$this->_prefixConfigurableAttributeGroup.'product_id = '.$product->getId();
        $data = $this->query($sql);
        $product->setConfigurableAttributeGroup($modelAttributeGroup->parseEntity(VSArray::first($data)));
        // ddd($product);
        // Load attributes
        $sql = 'SELECT * FROM '.$this->_tableConfigurableAttribute.' ca
            WHERE '.$this->_prefixConfigurableAttribute.'product_id = '.$product->getId();
        $data = $this->query($sql);
        $attributeIds = [];
        foreach($data as $row) {
            $attributeIds[] = $row[$this->_prefixConfigurableAttribute.'attribute_id'];
        }

        if(empty($attributeIds)) return;

        $attributes = $modelAttribute->getByIds($attributeIds);
        if(empty($attributes)) return;

        $product->addConfigurableAttributes($attributes);

        // Load configurable products
        $sql = 'SELECT p.* FROM '.$this->_tableConfigurableProduct.' cp
            LEFT JOIN '.$this->_tableName.' p
            ON cp.'.$this->_prefixConfigurableProduct.'item_id = p.'.$this->_primaryKey.'
            WHERE cp.'.$this->_prefixConfigurableProduct.'product_id = '.$product->getId();
        
        $data = $this->query($sql);
        $products = $this->parseEntities($data);
        $product->addConfigurableProducts($products);

        $modelAttribute->loadByObjects($products);

        return $products;
    }
}
