<?php
/**
 * Class VSWarehouseTrackingItemEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseTrackingItemEntity extends VSEntity {
    private $__trackingTime = null;
    private $__tracking = null;

    public function tracking() {
        return $this->__tracking;
    }

    public function setTracking(VSWarehouseTrackingEntity $tracking) {
        $this->__tracking = $tracking;
        return $this;
    }

    public function trackingTime() {
        return $this->__trackingTime;
    }

    public function setTrackingTime(VSWarehouseTrackingTimeEntity $trackingTime) {
        $this->__trackingTime = $trackingTime;
    }
}
