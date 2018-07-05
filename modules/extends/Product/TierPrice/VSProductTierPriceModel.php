<?php
/**
 * Class VSProductTierPriceModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once "VSModelTrait.php";

class VSProductTierPriceModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_tier_prices';
     protected $_primaryKey     = 'product_tier_prices_id';
     protected $_fieldPrefix    = 'product_tier_prices_';
     //protected $_multipleCategory = true;

     use VSTierPriceModelTrait;

     public function deleteItem($id){
        if(empty($id))
            return false;

        $sql='DELETE FROM '.$this->_tableName.' '.
            'WHERE '.$this->_primaryKey.'=?';

        $result = $this->query($sql,array($id));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Update error. Query: " . $sql);
        }

        return true;
     }

     public function addToProduct($productId = 0, $data = array()) {
         if(empty($productId) || empty($data['tier_prices']) || empty($data['tier_quantities'])) return;

         $tierData = array('product_id' => $productId);
         foreach($data['tier_quantities'] as $key => $quantity) {
             if(empty(intval($quantity))) continue;

             $tierData['quantity'] = $quantity;
             $tierData['price'] = $data['tier_prices'][$key];

             $this->add($tierData);
         }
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
}
