<?php
/**
 * Class VSLocationModel
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSLocationModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'locations';
     protected $_primaryKey     = 'locations_id';
     protected $_fieldPrefix    = 'locations_';

     public function addItems($objectType = "", $itemId = 0, $addresses = array(), $areas = array()) {
         if(empty($objectType) || empty($itemId)) {
             throw new VSException(__METHOD__." - Object type and item id cannot be empty");
         }

         $data = array(
            $this->_fieldPrefix.'object_type'   => $objectType,
            $this->_fieldPrefix.'item_id'       => $itemId
        );

        $locationIds = array();
         foreach($addresses as $index => $address) {
             $data[$this->_fieldPrefix.'address'] = $address;
             $data[$this->_fieldPrefix.'area_id'] = $areas[$index];
             $locationIds[] = $this->add($data);
         }

         return $locationIds;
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

     public function getAll()
     {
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
