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
     * Get products by specified attributes.
     *
     * @param array $attributes
     * @param array $filters
     * @return array
     */
    public function getByAttributes($attributes = [], $filters = []):array {
        $tableAttributeObject = TABLE_PREFIX.'attributes_objects';
        $prefixAttributeObject = 'attributes_objects_';

        $sql = 'SELECT p.* FROM '.$this->_tableName.' p
            LEFT JOIN '.$tableAttributeObject.' ao
                ON ao.'.$prefixAttributeObject.'object_id = p.'.$this->_primaryKey;
        
        // Initialize condtions
        $conditions = [];
        $conditions[] = 'ao.'.$prefixAttributeObject.'attribute_id IN ('.VSString::implode(',', VSArray::keys($attributes)).')
            AND '.$prefixAttributeObject.'object_type = '.$this->doQuote('Product');

        if(!empty($filters['type'])) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'type IN('.VSString::implode(',', $filters['type']).')';
        }
        
        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions).' ORDER BY p.'.$this->_primaryKey.' DESC';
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

        // Load configuration products
        $sql = 'SELECT p.* FROM '.$this->_tableConfigurableProduct.' cp
            LEFT JOIN '.$this->_tableName.' p
            ON cp.'.$this->_prefixConfigurableProduct.'item_id = p.'.$this->_primaryKey.'
            WHERE cp.'.$this->_prefixConfigurableProduct.'product_id = '.$product->getId();
        
        $data = $this->query($sql);
        foreach($data as $row) {
            $productItem = $this->parseEntity($row);
            if($product->lowestPrice() > $productItem->getPrice()) $product->setLowestPrice($productItem->getPrice());
            if($product->highestPrice() < $productItem->getPrice()) $product->setHighestPrice($productItem->getPrice());
            
            $products[$productItem->getId()] = $productItem;
        }

        $product->addConfigurableProducts($products);

        $modelAttribute->loadByObjects($products);

        return $products;
    }
}
