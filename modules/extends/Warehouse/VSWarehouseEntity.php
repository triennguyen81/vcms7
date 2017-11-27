<?php
/**
 * Class VSWarehouseEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseEntity extends VSEntity {
    private $__trackings = array();

    public function isNeededToOrder() {
        return $this->getNeededOrder() == 1;
    }
    
    public function trackings() {
        return $this->__trackings;
    }

    public function addTrackings($trackings = array()) {
        $this->__trackings += $trackings;
    }
}
