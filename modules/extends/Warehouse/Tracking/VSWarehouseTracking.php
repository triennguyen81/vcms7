<?php
/**
 * Class VSWarehouseTracking
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseTracking {
    protected $_tracking = null;
    protected $_deposit = null;
    protected $_withdraw = null;
    protected $_quantity = null;
    protected $_inventory = null;

    public function inventory() {
        return $this->_inventory;
    }

    public function quantity() {
        return $this->_quantity;
    }

    public function withdraw() {
        return $this->_withdraw;
    }

    public function deposit() {
        return $this->_deposit;
    }

    public function __construct(VSWarehouseTrackingEntity $tracking, $data = array()) {
        $this->_tracking = $tracking;
        $this->_deposit = empty($data['deposit'])?0:$data['deposit'];
        $this->_withdraw = empty($data['withdraw'])?0:$data['withdraw'];
        $this->_quantity = empty($data['quantity'])?0:$data['quantity'];
        $this->_inventory = empty($data['inventory'])?0:$data['inventory'];
    }

    public function tracking() {
        return $this->_tracking;
    }

    public function setTracking(VSWarehouseTrackingEntity $tracking) {
        $this->_tracking = $tracking;
        return $this;
    }
}
