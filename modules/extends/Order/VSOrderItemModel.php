<?php
/**
 * Class VSOrderItemModel
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

 class VSOrderItemModel extends VSModelBackend
 {
     protected $_tableName          = TABLE_PREFIX . 'orders_products';
     protected $_primaryKey         = 'orders_products_id';
     protected $_fieldPrefix        = 'orders_products_';

     public function __construct()
     {
         parent::__construct();
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function getByOrderId($orderId = 0) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix."order_id" => $orderId
         ));

         $items = array();
        //  $productIds = array();
         foreach($data as $row) {
             $item = $this->parseEntity($row);
             $items[$item->getId()] = $item;
            //  $productIds[] = $item->getProductId();
         }

        //  $modelProduct = VSModel::load("Product");
        //  $products = $modelProduct->getByIds($productIds);
        //  foreach($items as $item) {
        //      if(!isset($products[$item->getProductId()])) continue;
         //
        //     $item->setProduct($products[$item->getProductId()]);
        //  }

         $this->_items += $items;

         return $items;
     }
 }
