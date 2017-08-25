<?php
/**
 * Class VSWarehouseTrackingItemEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Warehouse 1.0
 */

class VSWarehouseTrackingItemEntity extends VSEntity {
    private $__trackingTime = null;

    public function trackingTime() {
        return $this->__trackingTime;
    }

    public function setTrackingTime(VSWarehouseTrackingTimeEntity $trackingTime) {
        $this->__trackingTime = $trackingTime;
    }
}
