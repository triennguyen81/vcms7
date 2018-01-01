<?php
/**
 * Class VSProductTierPricePublicModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once "VSModelTrait.php";

class VSProductTierPricePublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_tier_prices';
     protected $_primaryKey     = 'product_tier_prices_id';
     protected $_fieldPrefix    = 'product_tier_prices_';
     //protected $_multipleCategory = true;

     use VSTierPriceModelTrait;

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
