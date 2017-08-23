<?php
/**
 * Class VSPosProductEventHandler
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosProductEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function __construct() {
        parent::__construct();
    }

    public function init() {
        VSEvent::listen('admin/product/beforeEdit','VSPosProductEventHandler::addPriceChangeHistory');
    }

    /**
     * A trigger called when product edit and price change.
     */
    public static function addPriceChangeHistory($productId, $data = array()) {
        $modelProduct = VSModel::getInstance()->load('Product');
        $product = $modelProduct->getItem($productId);

        if(floatval($product->getPrice()) === floatval($data['price'])) return;

        $modelPos = VSModel::getInstance()->load('Pos');
        $modelTargetPrice = VSModel::getInstance()->load($modelPos,'Target/TargetPrice');
        $modelTargetPrice->addProductPriceChange($productId, $data['price']);
    }
}
