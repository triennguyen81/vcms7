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
    protected $_tableConfigurableAttribute = TABLE_PREFIX.'product_configurable_attributes';
    protected $_prefixConfigurableAttribute = 'product_configurable_attributes_';

    protected $_tableConfigurableProduct = TABLE_PREFIX.'product_configurable_products';
    protected $_prefixConfigurableProduct = 'product_configurable_products_';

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

        // Load attributes
        $sql = 'SELECT * FROM '.$this->_tableConfigurableAttribute.' ca
            WHERE '.$this->_prefixConfigurableAttribute.'product_id = '.$product->getId();
        $data = $this->query($sql);
        $attributeIds = [];
        foreach($data as $row) {
            $attributeIds[] = $row[$this->_prefixConfigurableAttribute.'attribute_id'];
        }

        if(empty($attributeIds)) return;

        $modelAttribute = VSModel::load('Attribute');
        $attributes = $modelAttribute->getByIds($attributeIds);
        if(empty($attributes)) return;

        $product->addConfigurableAttributes($attributes);

        // Load configurable products
        $cpPrefix = 'product_configurable_products_';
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
