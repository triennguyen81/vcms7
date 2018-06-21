<?php
/**
 * Class VSShippingModel
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Shipping 1.0
 */

require_once VS_EXTEND_PATH.'Product'.DS.'VSProductModel'.PHP_EXT;

class VSShippingModel extends VSProductModel {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'products';
     protected $_primaryKey     = 'products_id';
     protected $_fieldPrefix    = 'products_';

     public $modelArea = null;

     public function getItem($shippingId = 0, $reload = false) {
         $shipping = parent::getItem($shippingId, $reload);

         $this->modelArea->loadByShipping($shipping);

         return $shipping;
     }

     public function add($data = []) {
         $shippingId = parent::add($data);

         foreach($data['areas'] as $areaId) {
             $this->modelArea->add([
                 'shiping_id' => $shippingId,
                 'area_id' => $areaId
             ]);
         }

         return $shippingId;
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
         $this->modelArea = VSModel::load($this, 'Area');
     }
}
