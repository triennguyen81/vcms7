<?php
/**
 * Class VSShippingAreaModel
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Shipping 1.0
 */

class VSShippingAreaModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'shippings_areas';
     protected $_primaryKey     = 'shippings_areas_id';
     protected $_fieldPrefix    = 'shippings_areas_';

     protected $_tableArea = TABLE_PREFIX.'location_areas';
     protected $_prefixArea = 'location_areas_';
     //protected $_multipleCategory = true;

     public function add($data = []) {
         if(empty($data['area_id']) || empty($data['shipping_id'])) {
             throw new VSException(__METHOD__.' - Neither area id or shipping id specified to add');
         }

         return parent::add($data);
     }

     public function removeShippingId($areaId = 0, $shippingId = 0) {
         if(empty($areaId) || empty($shippingId)) {
             throw new VSException(__METHOD__.' - Neither area id or shipping id specified to remove');
         }

         $this->massDelete([
             $this->_fieldPrefix.'area_id' => $areaId,
             $this->_fieldPrefix.'shipping_id' => $shippingId
         ]);
     }

     public function loadByShipping(VSShippingEntity $shipping) {
         $sql = 'SELECT a.* FROM '.$this->_tableName.' sa
            LEFT JOIN '.$this->_tableArea.' a
                ON a.'.$this->_prefixArea.'id = sa.'.$this->_fieldPrefix.'area_id
            WHERE '.$this->_fieldPrefix.'shipping_id = '.$shipping->getId();
         $data = $this->query($sql);

         $modelLocation = VSModel::load('Location');
         $modelArea = VSModel::load($modelLocation, 'Area');

         $areas = [];
         foreach($data as $row) {
             $area = $modelArea->parseEntity($row);
             $shipping->addParent($area);
             $areas[$area->getId()] = $area;
         }

         return $areas;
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
