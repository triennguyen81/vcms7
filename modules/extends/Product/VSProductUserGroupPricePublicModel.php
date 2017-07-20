<?php
/**
 * Class VSProductUserGroupPriceModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once "Trait/VSUserGroupPrice.php";

class VSProductUserGroupPricePublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_user_group_price';
     protected $_primaryKey     = 'product_user_group_price_id';
     protected $_fieldPrefix    = 'product_user_group_price_';
     //protected $_multipleCategory = true;

     /**
      * Load user group prices for list of products.
      * @param  array  $products
      * @return array - List of prices.
      */
     public function loadForProducts($products = array()) {
         if(VSSetting::s('product_use_user_group_price',0)==0 || empty($products)) return;

         $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."product_id IN (".VSString::implode(",",VSArray::keys($products)).")";
        $data = $this->query($sql);

        $prices = array();
        foreach($data as $row) {
            $price = $this->parseEntity($row);
            $product = $products[$price->getProductId()];
            if(empty($product)) continue;

            $product->addUserGroupPrice($price);
            $prices[$price->getId()] = $price;
        }

        return $prices;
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
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     use VSUserGroupPriceModelTrait;
}
