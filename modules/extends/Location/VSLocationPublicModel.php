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

class VSLocationPublicModel extends VSModelPublic {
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
         $apiClassName      = "VS" . $apiName . "LocationAPI";
         $apiControllerPath = __DIR__ . DS . "API" . DS . $apiName . DS . $apiClassName . PHP_EXT;
// ddd($apiControllerPath);
         if (!VSFile::exists($apiControllerPath)) {
             throw new VSException(
                 "Hệ thống không hỗ trợ hình thức api mà bạn chọn",
                 'location_api_not_supported'
             );
         }

         // Require necessary files
         require_once __DIR__ . DS . "API" . DS . "VSLocationAPIInterface" . PHP_EXT;
         require_once __DIR__ . DS . "API" . DS . "VSLocationAPI" . PHP_EXT;
         require_once __DIR__ . DS . "API" . DS . "VSLocation" . PHP_EXT;
         require_once __DIR__ . DS . "API" . DS . "VSLocationInterface" . PHP_EXT;
         require_once $apiControllerPath;

         $apiController = new $apiClassName;
         if (!$apiController instanceof VSLocationAPIInterface) {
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

     public function mapObjects($objects = array()) {
         if(empty($objects)) return;

         $objectType = VSModule::parseModuleName(VSArray::first($objects));
         $sql = "SELECT * FROM ".$this->_tableName."
            WHERE ".$this->_fieldPrefix."object_type=".$this->doQuote($objectType)."
            AND ".$this->_fieldPrefix."object_id IN(".VSString::implode(",", VSArray::keys($objects)).")";

         $data = $this->query($sql);
         $locations = array();
         foreach($data as $row) {
             $location = $this->parseEntity($row);
             $objects[$location->getObjectId()]->setLocation($location);
             $locations[$location->getId()] = $location;
         }

         $this->modelArea->mapLocations($locations);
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

         $this->modelArea = VSModel::getInstance()->load($this, "Area");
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
