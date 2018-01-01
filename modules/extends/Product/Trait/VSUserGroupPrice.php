<?php
/**
 * Trait UserGroupPrice
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

trait VSUserGroupPriceModelTrait {
    /**
     * Get user group price for a product.
     * @param  VSProductEntity $product
     * @return VSEntity
     */
    public function getByProduct(VSProductEntity $product) {
        if(empty($product->getId())) return false;

        $data = $this->get(array(),array(
            $this->_fieldPrefix.'product_id' => $product->getId()
        ));

        if(empty($data)) return false;

        $prices = $this->parseEntities($data);

        return $prices;
    }
}
