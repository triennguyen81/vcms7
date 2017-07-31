<?php
/**
 * Class VSLocationModel
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4, Location 1.0
 */

class VSLocationModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'locations';
     protected $_primaryKey     = 'locations_id';
     protected $_fieldPrefix    = 'locations_';

     protected $_tableLocationArea = TABLE_PREFIX.'locations_areas';
     protected $_locationAreaPrefix = 'locations_areas_';

     public $modelArea = null;

     public function getAPIController()
     {
         $apiName           = VSString::toTitle(VSSetting::s('location_api', 'Internal'));
         $apiClassName      = "VS" . $apiName . "Location";
         $apiControllerPath = __DIR__ . DS . "API" . DS . $apiName . DS . $apiClassName . PHP_EXT;

         if (!VSFile::exists($apiControllerPath)) {
             throw new VSException(
                 "Hệ thống không hỗ trợ hình thức api mà bạn chọn",
                 'location_api_not_supported'
             );
         }

         // Require necessary files
         require_once __DIR__ . DS . "API" . DS . "VSLocationInterface" . PHP_EXT;
         require_once __DIR__ . DS . "API" . DS . "VSLocation" . PHP_EXT;
         require_once __DIR__ . DS . "API" . DS . "VSLocationEntity" . PHP_EXT;
         require_once __DIR__ . DS . "API" . DS . "VSLocationEntityInterface" . PHP_EXT;
         require_once $apiControllerPath;

         $apiController = new $apiClassName;
         if (!$apiController instanceof VSLocationInterface) {
             throw new VSException("Hình thức api không hợp lệ", 'location_invalid_api');
         }

         return $apiController;
     }

     public function loadAreas(VSEntity $location = null) {
         if(null === $location) return array();
         $areas = $this->modelArea->getByLocation($location);
         $location->addParents($areas);

         return $areas;
     }

     public function getByObject($object = null) {
         if(empty($object)) {
             throw new VSException(__METHOD__." - Object is not specified to get location");
         }

         $objectType = VSModule::parseModuleName($object);
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'object_type' => $objectType,
             $this->_fieldPrefix.'object_id' => $object->getId()
         ));

         if(empty($data)) return false;

         $location = $this->parseEntity(VSArray::first($data));

         $this->loadAreas($location);
         $object->setLocation($location);

         return $location;
     }

     public function addAreas($locationId, $areaId) {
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
     }

     public function getItem($locationId = 0, $reload = false) {
         $location = parent::getItem($locationId, $reload);

         $this->loadAreas($location);

         return $location;
     }

     public function edit($locationId = 0, $data = array()) {
         parent::edit($locationId, $data);

         $location = $this->getItem($location);

         $this->massDelete(
             array($this->_locationAreaPrefix.'location_id' => $locationId),
             $this->_tableLocationArea
         );

         if(!empty($data['area_id'])) $this->addAreas($locationId, $data['area_id']);

         return $location;
     }

     public function addObject(VSEntity $object = null, $data = array()) {
         if(empty($object)) {
             throw new VSException(__METHOD__." - Object is not specified to add location");
         }

         if(empty($data)) return;

         $objectType = VSModule::parseModuleName($object);
         // Check if object's location existed? If yes, just update location
         $location = $this->getByObject($object);
         if(false !== $location) {
             $this->edit($location->getId(), $data);
         }
         else {
             $data['object_type']  = $objectType;
             $data['object_id']  = $object->getId();

             $locationId = $this->add($data);
         }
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

         $this->modelArea = VSModel::getInstance()->load($this,"Area");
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
