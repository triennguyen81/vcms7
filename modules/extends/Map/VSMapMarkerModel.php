<?php
/**
 * Class VSMapMarkerModel
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */

class VSMapMarkerModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'map_markers';
     protected $_primaryKey     = 'map_markers_id';
     protected $_fieldPrefix    = 'map_markers_';

     protected $_tableMapMarker = TABLE_PREFIX.'maps_markers';
     protected $_prefixMapMarker = 'maps_markers_';


     public function copy(VSMapEntity $source, VSMapEntity $destination) {
         $markers = $this->loadByMap($source);
         foreach($markers as $marker) {
             $this->addToMap($destination, array(
                 'title' => $marker->getTitle(),
                 'description' => $marker->getDescription(),
                 'longitude' => (string) $marker->lng(),
                 'latitude' => (string) $marker->lat()
             ));
         }
     }

     public function move(VSMapEntity $map, VSMapMarkerEntity $marker, $lat = 0, $lng = 0) {
         $result = $this->update(array(
             $this->_prefixMapMarker.'longitude' => $lng,
             $this->_prefixMapMarker.'latitude' => $lat
         ), array(
             $this->_prefixMapMarker.'map_id' => $map->getId(),
             $this->_prefixMapMarker.'marker_id' => $marker->getId()
         ), '', $this->_tableMapMarker);

         if(false === $result) {
             throw new VSException('Có lỗi xảy ra trong quá trình thêm địa điểm vào bản đổ','map_marker_insert_error');
         }
     }

     public function loadByMap(VSMapEntity $map) {
         $sql = 'SELECT * FROM '.$this->_tableName.' mk
            LEFT JOIN '.$this->_tableMapMarker.' mmk
                ON mmk.'.$this->_prefixMapMarker.'marker_id = mk.'.$this->_primaryKey.'
            WHERE mmk.'.$this->_prefixMapMarker.'map_id = '.$map->getId().'
            ORDER BY mmk.'.$this->_prefixMapMarker.'longitude, mmk.'.$this->_prefixMapMarker.'latitude';
        $data = $this->query($sql);

        $markers = [];
        foreach ($data as $row) {
            $marker = $this->parseEntity($row);
            $markers[$marker->getId()] = $marker;
        }

        $map->addMarkers($markers);

        return $markers;
     }

     public function addToMap(VSMapEntity $map, $data = array()) {
         $markerId = $this->add($data);

         $result = $this->insert(array(
             $this->_prefixMapMarker.'map_id' => $map->getId(),
             $this->_prefixMapMarker.'marker_id' => $markerId,
             $this->_prefixMapMarker.'longitude' => $data['longitude'],
             $this->_prefixMapMarker.'latitude' => $data['latitude']
         ), $this->_tableMapMarker);

         if(false === $result) {
             throw new VSException('Có lỗi xảy ra trong quá trình thêm địa điểm vào bản đổ','map_marker_insert_error');
         }

         return $markerId;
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

     public function getAll($active = false)
     {
         // $elements = array();
         // $where    = array($this->_fieldPrefix . '' => );
         // if ($active) {
         //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         // }
         // $elements['where'] = $where;
         // $elements['pagesize'] = ;
         //
         // $data     = $this->getPagingData($elements);
         // $items = array();
         // foreach ($data as $k => $v) {
         //     $item                     = clone $this->_entity->init($v);
         //     $items[$item->getId()] = $item;
         // }
         //
         // $this->_items = array_merge($items, $this->_items);
         //
         // return $items;
     }
}
