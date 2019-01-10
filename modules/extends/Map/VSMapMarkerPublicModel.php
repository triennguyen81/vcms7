<?php
/**
 * Class VSMapMarkerPublicModel
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */

class VSMapMarkerPublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'map_markers';
    protected $_primaryKey     = 'map_markers_id';
    protected $_fieldPrefix    = 'map_markers_';

    protected $_tableMapMarker  = TABLE_PREFIX . 'maps_markers';
    protected $_prefixMapMarker = 'maps_markers_';

    public function loadByMap($map)
    {
        if (!($map instanceof VSMapEntity)) {
            return;
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' mk
            LEFT JOIN ' . $this->_tableMapMarker . ' mmk
                ON mmk.' . $this->_prefixMapMarker . 'marker_id = mk.' . $this->_primaryKey . '
            WHERE mmk.' . $this->_prefixMapMarker . 'map_id = ' . $map->getId() . '
                AND mk.' . $this->_fieldPrefix . 'status = 1
            ORDER BY mmk.' . $this->_prefixMapMarker . 'longitude, mmk.' . $this->_prefixMapMarker . 'latitude';
        $data = $this->query($sql);

        $markers = [];
        foreach ($data as $row) {
            $marker                    = $this->parseEntity($row);
            $markers[$marker->getId()] = $marker;
        }

        $map->addMarkers($markers);

        return $markers;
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
