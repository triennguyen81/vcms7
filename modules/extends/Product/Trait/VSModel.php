<?php
/**
 * Trait VSProductModelTrait
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

trait VSProductModelTrait {
    /**
     * Load configurable data to a configurable product.
     * @param  VSProductEntity $product
     * @return VSProductEntity - Product after loaded data.
     */
    public function loadConfigurableData(VSProductEntity $product) {
        if($product->getType() != VSProductType::CONFIGURABLE) return;

        // Load attributes
        $caPrefix = "product_configurable_attributes_";
        $sql = "SELECT * FROM ".TABLE_PREFIX."product_configurable_attributes ca ".
            "WHERE ".$caPrefix."product_id=".$product->getId();
        $data = $this->query($sql);
        $attributeIds = array();
        foreach($data as $row) {
            $attributeIds[] = $row[$caPrefix."attribute_id"];
        }
        if(empty($attributeIds)) return;

        $modelAttribute = VSModel::getInstance()->load("Attribute");
        $attributes = $modelAttribute->getByIds($attributeIds);
        if(empty($attributes)) return;

        $product->addConfigurableAttributes($attributes);
        // Load configurable products
        $cpPrefix = "product_configurable_products_";
        $sql = "SELECT p.* FROM ".TABLE_PREFIX."product_configurable_products cp ".
            "LEFT JOIN ".$this->_tableName." p ".
            "ON cp.".$cpPrefix."item_id=p.".$this->_primaryKey.
            " WHERE cp.".$cpPrefix."product_id=".$product->getId();
        $data = $this->query($sql);
        $products = $this->parseEntities($data);
        $product->addConfigurableProducts($products);

        $modelAttribute->loadForObjects($products);

        return $product;
    }
}
