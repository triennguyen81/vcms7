<?php
/**
 * Class VSLocationModel
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4, Location 1.0
 */

require_once __DIR__.DS."Trait".DS."VSModel".PHP_EXT;

class VSLocationModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'locations';
     protected $_primaryKey     = 'locations_id';
     protected $_fieldPrefix    = 'locations_';

     protected $_tableLocationArea = TABLE_PREFIX.'locations_areas';
     protected $_locationAreaPrefix = 'locations_areas_';

     public $modelArea = null;

     use VSLocationModelTrait;

     public function addAreas($locationId, $areaId) {
         $this->massDelete(
             array($this->_locationAreaPrefix.'location_id' => $locationId),
             $this->_tableLocationArea
         );

         $areas = $this->modelArea->getPath($areaId);

         foreach($areas as $area) {
             $relData = array(
                 $this->_locationAreaPrefix.'location_id' => $locationId,
                 $this->_locationAreaPrefix.'area_id' => $area->getId()
             );

             $this->insert($relData, $this->_tableLocationArea);
         }
     }

     public function add($data = array()) {
         $locationId = parent::add($data);
         if(!empty($data['area_id'])) $this->addAreas($locationId, $data['area_id']);

         return $locationId;
     }

     public function getItem($locationId = 0, $reload = false) {
         $location = parent::getItem($locationId, $reload);

         $this->loadAreas($location);

         return $location;
     }

     public function edit($locationId = 0, $data = array()) {
         parent::edit($locationId, $data);

         $location = $this->getItem($location);
         if(!empty($data['area_id'])) $this->addAreas($locationId, $data['area_id']);

         return $location;
     }

     /**
      * Add an object map to a location.
      * @param  VSEntity $object
      * @param  array  $data
      * @return VSLocationEntity - Added location.
      */
     public function addObject(VSEntity $object = null, $data = array()) {
         if(empty($object)) {
             throw new VSException(__METHOD__." - Object is not specified to add location");
         }

         if(empty($data)) return;

         $objectType = VSModule::parseName($object);

         // Check if object's location existed? If yes, just update location
         $location = $this->loadByObject($object);
         if(false !== $location) {
             $this->edit($location->getId(), $data);
         }
         else {
             $data['object_type']  = $objectType;
             $data['object_id']  = $object->getId();

             $locationId = $this->add($data);
             $location = $this->getItem($locationId);
         }

         // Get Google latitude and longitude
         if(VSSetting::s('location_auto_update_coordinate', 1)) {
             $position = VSGoogleMap::getPositionByAddress($location->getFullAddress());
             if(false !== $position) {
                 $this->edit($location->getId(), $position->toArray());
             }
         }

         return $location;
     }

     public function addItems($objectType = "", $itemId = 0, $addresses = array(), $areas = array()) {
         if(empty($objectType) || empty($itemId)) {
             throw new VSException(__METHOD__." - Object type and item id cannot be empty");
         }

         $data = array(
            'object_type'   => $objectType,
            'item_id'       => $itemId
        );

        $locationIds = array();
         foreach($addresses as $index => $address) {
             $data['address'] = $address;
             $data['area_id'] = $areas[$index];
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

         $this->modelArea = VSModel::load($this,"Area");
     }

     public function getAll()
     {
         $data     = $this->getPagingData($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
