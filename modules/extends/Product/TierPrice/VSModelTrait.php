<?php
/**
 * Trait VSTierPriceModelTrait
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

trait VSTierPriceModelTrait {
    public function loadByProduct($product = null) {
        if(!$product instanceof VSProductEntity) return [];
        
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'product_id' => $product->getId()
        ),"ORDER BY ".$this->_fieldPrefix.'quantity');

        if(empty($data)) return;

        $prices = $this->parseEntities($data);
        $product->addTierPrices($prices);

        return $prices;
    }
}
