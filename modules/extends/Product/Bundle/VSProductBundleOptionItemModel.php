<?php
/**
 * Class VSProductBundleOptionItemModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductBundleOptionItemModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_bundle_items';
     protected $_primaryKey     = 'product_bundle_items_id';
     protected $_fieldPrefix    = 'product_bundle_items_';

     private $__productModel = null;

     //protected $_multipleCategory = true;
     /**
      * Add bundle items by list of products
      * @param  integer $optionId - Option id.
      * @param  array   $products - List of VSProductEntity.
      */
     public function addByProducts($optionId = 0, $products = array()) {
         if(empty($optionId) || empty($products)) return;

         $optionId = intval($optionId);

         $maxOrder = $this->max($this->_fieldPrefix.'order',array(
             $this->_fieldPrefix.'option_id' => $optionId,
         ));

         $data = array(
             $this->_fieldPrefix.'option_id' => $optionId,
             $this->_fieldPrefix.'default_quantity' => 1,
             $this->_fieldPrefix.'user_define' => 0
         );

         $itemIds = array();
         foreach($products as $product) {
             if(!$product instanceof VSProductEntity) continue;
             $maxOrder++;
             $data[$this->_fieldPrefix.'product_id'] = $product->getId();
             $data[$this->_fieldPrefix.'order'] = $maxOrder;

             $itemIds[] = $this->add($data);
         }

         return $itemIds;
     }

     public function updateOrder($id=0,$order=0) {
         if(empty($id)) {
             throw new VSException(__METHOD__." - Unidentified id to update order");
         }

         $item = $this->getItem($id);
         // Moving up setting
         $operator = "+";
         $greater = intval($item->getOrder());
         $lesser = intval($order);
         if($item->getOrder() < $order) {
             // Moving down
             $operator = "-";
             $greater = intval($order);
             $lesser = intval($item->getOrder());
         }

         $sql = "UPDATE ".$this->_tableName." ".
                "SET ".$this->_fieldPrefix."order=".$this->_fieldPrefix."order".$operator."1 ".
                "WHERE ".$this->_fieldPrefix."order >= ? AND ".$this->_fieldPrefix."order <= ? ".
                "AND ".$this->_fieldPrefix."option_id = ?";

        $result = $this->query($sql,array($lesser,$greater,$item->getOptionId()));
        if($result === false) {
            throw new VSException(__METHOD__." - There was an error while sorting items");
        }

        $result = parent::updateOrder($id,$order);
        if($result === false) {
            throw new VSException(__METHOD__." - There was an error while updating item order");
        }

        return true;
     }

     /**
      * Override method of getByIds.
      * @param  array  $ids - List of item id to get items.
      * @return array      - List of VSProductBundleOptionItemEntity.
      */
     public function getByIds($ids = array(), $pageSize=0) {
         $items = parent::getByIds($ids);
         $productIds = array();
         foreach($items as $item) {
             $productIds[$item->getId()] = $item->getProductId();
         }

         $products = $this->__productModel->getByIds($productIds);
         foreach($productIds as $itemId => $productId) {
             $items[$itemId]->setProduct($products[$productId]);
         }

         return $items;
     }

     /**
      * Get all item in an option.
      * @param  integer $optionId - Option's id to get its item.
      * @return array            - List of VSProductBundleOptionItemEntity
      */
     public function addToOptions($options = array()) {
         if(empty($options)) return;

         $sql = "SELECT * FROM ".$this->_tableName." ".
            "WHERE ".$this->_fieldPrefix."option_id IN (".implode(",",array_keys($options)).") ".
            "ORDER BY ".$this->_fieldPrefix.'order';
         $data = $this->query($sql);

         // Add item to option
         $items = array();
         $productIds = array();
         foreach($data as $v) {
             $item = clone $this->_entity->init($v);
             $options[$item->getOptionId()]->addItem($item);
             $items[$item->getId()] = $item;
             $productIds[$item->getId()] = $item->getProductId();
         }
         // Set products to items.
         $products = $this->__productModel->getByIds($productIds);
         foreach($productIds as $itemId => $productId) {
             $item = $items[$itemId];
             $product = $products[$productId];
             $item->setProduct($products[$productId]);

             $bundleProductId = $options[$item->getOptionId()]->getProductId();
             $bundleProduct = $this->__productModel->getItem($bundleProductId);
             if($bundleProduct->lowestPrice() > $product->getPrice()) $bundleProduct->setLowestPrice($product->getPrice());
             if($bundleProduct->highestPrice() < $product->getPrice()) $bundleProduct->setHighestPrice($product->getPrice());
          }

          return $items;
     }

     /**
      * Get instance of object for Singleton.
      * @return $__instance - Instance of object.
      */
     public static function getInstance()
     {
         if (null === self::$__instance) {
             self::$__instance = new self();
         }

         return self::$__instance;
     }

     /**
      * Class constructor. A model need to load an enity.
      */
     public function __construct()
     {
         parent::__construct();
         $this->__productModel = VSModel::getInstance()->load('Product');
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function getAll($active = false)
     {
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPaging($elements);
        //  $items = array();
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
         //
        //  $this->_items = array_merge($items, $this->_items);
         //
        //  return $items;
     }
}
