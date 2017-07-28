<?php
/**
 * Class VSLocationPublicModel
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Location 1.1
 */

class VSLocationPublicModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'locations';
     protected $_primaryKey     = 'locations_id';
     protected $_fieldPrefix    = 'locations_';

     protected $_tableLocationArea = TABLE_PREFIX.'locations_areas';
     protected $_locationAreaPrefix = 'locations_areas_';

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

     public function getObjectIdsByAreaIdQuery($objectType = "", $locationId = 0, $objectIdFieldAlias = "") {
         return $sql = "SELECT l.".$this->_fieldPrefix."object_id AS ".$objectIdFieldAlias." FROM ".$this->_tableName." l
            LEFT JOIN ".$this->_tableLocationArea." la
            ON la.".$this->_locationAreaPrefix."location_id=l.".$this->_primaryKey."
            WHERE la.".$this->_locationAreaPrefix."area_id=".intval($locationId);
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
