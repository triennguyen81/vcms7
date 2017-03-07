<?php
/**
 * Class VSProductBundleOptionModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductBundleOptionModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_bundle_options';
     protected $_primaryKey     = 'product_bundle_options_id';
     protected $_fieldPrefix    = 'product_bundle_options_';
     protected $_itemModel = null;
     //protected $_multipleCategory = true;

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

     public function getItemModel() {
         return $this->_itemModel;
     }

     /**
      * Class constructor. A model need to load an enity.
      */
     public function __construct()
     {
         parent::__construct();
         $this->_itemModel = VSModel::getInstance()->load($this,'BundleOptionItem');
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function loadForProducts($products=array()) {
         if(empty($products)) return;

         $sql = "SELECT * FROM ".$this->_tableName." ".
            "WHERE ".$this->_fieldPrefix."product_id IN (".VSString::implode(",",VSArray::keys($products)).")";
         $data = $this->query($sql);

         $options = array();
         foreach($data as $row) {
             $option = clone $this->_entity->init($row);
             $products[$option->getProductId()]->addBundleOption($option);
             $options[$option->getId()] = $option;
         }

         $this->_itemModel->addToOptions($options);
     }

     /**
      * Get bundle options by product id.
      * @param  string $productId - Product id.
      * @return array            - List of VSProductBundleOptionEntity
      */
     public function getByProductId($productId = "") {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'product_id' => intval($productId)
         ));

         $options = array();
         foreach($data as $v) {
             $option = clone $this->_entity->init($v);
             $options[$option->getId()] = $option;
         }
         // Add items to options
         $this->_itemModel->addToOptions($options);

         return $options;
     }

     public function getAll($active = false)
     {
         $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
         if ($active) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }
         $elements['where'] = $where;
        //  $elements['pagesize'] = ;

         $data     = $this->getPaging($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
