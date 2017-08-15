<?php
/**
 * Class VSWarehouseTrackingEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Warehouse 1.0
 */

class VSWarehouseTrackingEntity extends VSEntity {
    private $__unit = null;
    private $__depositTrackingDays = array();
    private $__quantityTrackingDays = array();

    public function quantityTrackingDays() {
        return $this->__quantityTrackingDays;
    }

    public function addQuantityTrackingDay($trackingDay) {
        $this->__quantityTrackingDays[$trackingDay->getId()] = $trackingDay;
    }

    public function depositTrackingDays() {
        return $this->__depositTrackingDays;
    }

    public function addDepositTrackingDay($trackingDay) {
        $this->__depositTrackingDays[$trackingDay->getId()] = $trackingDay;
    }

    public function unit() {
        return $this->__unit;
    }

    public function setUnit($unit) {
        $this->__unit = $unit;
    }
}
