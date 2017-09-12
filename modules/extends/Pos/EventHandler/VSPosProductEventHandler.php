<?php
/**
 * Class VSPosProductEventHandler
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosProductEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function __construct() {
        parent::__construct();
    }

    public function init() {
        VSEvent::listen('admin/product/beforeEdit','VSPosProductEventHandler::editProduct');
    }

    /**
     * A trigger called when product edit and price change.
     */
    public static function editProduct(VSProductEntity $product, $data = array()) {
        // Get POS model
        $modelPos = VSModel::getInstance()->load('Pos');
        // Log price change
        if(floatval($product->getPrice()) !== floatval($data['price'])) {
            $modelTargetPrice = VSModel::getInstance()->load($modelPos,'Target/TargetPrice');
            $modelTargetPrice->addProductPriceChange($product, $data['price']);
        }

        if($product->getTitle() !== $data['title'] || $product->getSku() !== $data['sku']) {
            $modelTarget = VSModel::getInstance()->load($modelPos,'Target/');
            if($modelTarget->hasProduct($product)) {
                $modelTarget->updateProduct($product, $data);
            }
        }
    }
}
