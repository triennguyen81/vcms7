<?php
/**
 * Class VSInternalShipping
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once __DIR__ . DS ."VSInternalShippingEntity" . PHP_EXT;

class VSInternalShipping extends VSShipping implements VSShippingInterface {

    public function getProvinces() {
        $modelCategory = VSModel::getInstance()->load("Category");
        $provinces = $modelCategory->getModuleTopLevelCategories("Location");

        return $provinces;
    }

    /**
     * Get shipping object by address.
     * @param  mixed $address - String of address or array of partials address.
     * @return VSShippingEntity          - Shipping Entity instance as shipping object.
     */
    public function getByAddress($address = null) {
        // Partialize address string
        if(is_string($address)) {
            $areas = VSString::explode($address,",");
            // Remove the number and street
            VSArray::shift($areas);
            krsort($areas);
        }
        else {
            $areas = $address;
        }

        $areas = VSArray::trim($areas);
        if(empty($areas)) return false;

        $modelCategory = VSModel::getInstance()->load("Category");
        $categories = $modelCategory->getByTitle($areas,array('left DESC'));

        if(empty($categories)) return false;

        $modelProduct = VSModel::getInstance()->load("Product");
        $filters = array(
            'limit' => 1,
            'sort' => array('price' => "ASC")
        );

        $product = current($modelProduct->getByCategoryIds(VSArray::keys($categories), $filters));
        if(empty($product)) return false;

        $modelTierPrice = VSModel::getInstance()->load($modelProduct,"TierPrice/");
        $modelTierPrice->loadForProduct($product);


        $shipping = new VSInternalShippingEntity($product);

        return $shipping;
    }

    public function calculate($data = array()){

    }
    public function getAreas($areaId = 0, $customVar = null){
        
    }
}
