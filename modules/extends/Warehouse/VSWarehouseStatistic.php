<?php
/**
 * Class VSWarehouseStatistic
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

require_once __DIR__.DS.'Tracking'.DS.'VSWarehouseTracking'.PHP_EXT;

class VSWarehouseStatistic {
    private static $__instance = null;

    protected $_warehouses = array();
    protected $_trackings = array();
    protected $_trackingTimes = array();

    public function warehouses() {
        return $this->_warehouses;
    }

    public function addWarehouse(VSWarehouseEntity $warehouse = null) {
        if(null === $warehouse) return $this;
        
        $this->_warehouses[$warehouse->getId()] = $warehouse;
        return $this;
    }

    public function trackingTimes() {
        return $this->_trackingTimes;
    }

    public function addTrackingTimes($trackingTimes = array()) {
        $this->_trackingTimes = $trackingTimes;
        return $this;
    }

    public function trackings() {
        return $this->_trackings;
    }

    public function addTrackings($trackings = array()) {
        $this->_trackings = $trackings;
    }

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __construct() {}
}
