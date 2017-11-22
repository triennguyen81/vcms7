<?php
/**
 * Class VSWarehouseProductEventHandler
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

 class VSWarehouseProductEventHandler extends VSEventHandler implements VSEventHandlerInterface {
     public function __construct() {
         parent::__construct();
     }

     public function init() {
        //  VSEvent::listen('admin/product/beforeEdit','VSWarehouseProductEventHandler::editProduct');
     }

     /**
      * A trigger called when product edit and price change.
      */
     public static function editProduct(VSProductEntity $product, $data = array()) {
        //  // Get POS model
        //  $modelWarehouse = VSModel::load('Warehouse');
         //
        //  if($product->getTitle() !== $data['title'] || $product->getSku() !== $data['sku']) {
        //      $modelTracking = VSModel::load($modelWarehouse,'Tracking/');
        //      if($modelTracking->hasProduct($product)) {
        //          $modelTarget->updateProduct($product, $data);
        //      }
        //  }
     }
 }
