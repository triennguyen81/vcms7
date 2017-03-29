<?php
/**
 * Class VSOrderSubItemModel
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

 class VSOrderSubItemModel extends VSModelBackend
 {
     protected $_tableName          = TABLE_PREFIX . 'order_product_items';
     protected $_fieldPrefix        = 'order_product_items_';

     public function loadSubItems($items = array()) {
         $itemIds = array();
         foreach($items as $item) {
             $itemIds[] = $item->getId();
         }

         $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."parent_id IN (".VSString::implode(",", $itemIds).")";
        $data = $this->query($sql);

        $subItems = array();
        foreach($data as $row) {
            $subItem = $this->parseEntity($row);
            $items[$subItem->getParentId()]->addItem($subItem);
            $subItems[] = $subItem;
            // $productIds[$subItem->getProductId()] = $subItem->getProductId();
        }

        // $modelProduct = VSModel::getInstance()->load("Product");
        // $products = $modelProduct->getByIds($productIds);
        // foreach($subItems as $subItem) {
        //     if(!isset($products[$subItem->getProductId()])) continue;
        //    $subItem->setProduct($products[$subItem->getProductId()]);
        // }

        return $subItems;
     }

     public function __construct()
     {
         parent::__construct();
         $this->_entity = VSEntity::getInstance()->load($this);
     }

 }
