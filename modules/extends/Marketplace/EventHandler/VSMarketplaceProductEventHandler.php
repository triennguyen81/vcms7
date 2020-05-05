<?php
/**
 * Class VSMarketplaceProductEventHandler
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSMarketplaceProductEventHandler extends VSEventHandler implements VSEventHandlerInterface
{
    public function __construct()
    {
        parent::__construct();
    }

    public function init()
    {
        VSEvent::listen('Product/loadDetail', 'VSMarketplaceProductEventHandler::loadProductDetail');
    }

    public static function loadProductDetail(VSProductEntity $product = null) {
        if(null === $product) return null;

        $modelMarketplace = VSModel::load('Marketplace');
        $modelProduct = VSModel::load($modelMarketplace, 'Product');
        $modelProduct->loadSellers($product);
    }
}
