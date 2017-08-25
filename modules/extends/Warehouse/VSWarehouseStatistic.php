<?php
/**
 * Class VSWarehouseStatistic
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMs 7.4.2, Warehouse 1.0
 */

require_once __DIR__.DS.'Tracking'.DS.'VSWarehouseTracking'.PHP_EXT;

class VSWarehouseStatistic {
    private static $__instance = null;
    protected $_trackings = array();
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

    private function __construct()
    {
    }

    public function trackings() {
        return $this->_trackings;
    }

    public function addTrackings($trackings = array()) {
        $this->_trackings = $trackings;
    }
}
