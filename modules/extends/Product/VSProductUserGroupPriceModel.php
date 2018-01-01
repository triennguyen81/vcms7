<?php
/**
 * Class VSProductUserGroupPriceModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
require_once "Trait/VSUserGroupPrice.php";

class VSProductUserGroupPriceModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_user_group_price';
     protected $_primaryKey     = 'product_user_group_price_id';
     protected $_fieldPrefix    = 'product_user_group_price_';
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
