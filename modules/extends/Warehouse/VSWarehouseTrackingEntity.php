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

    public function unit() {
        return $this->__unit;
    }

    public function setUnit($unit) {
        $this->__unit = $unit;
    }
}
