<?php
/**
 * Class VSWarehouseTrackingTimeEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse
 */

class VSWarehouseTrackingTimeEntity extends VSEntity {
    private $__deposit = 0;
    private $__withdraw = 0;
    private $__quantity = 0;
    private $__date = null;

    protected $_trackingItems = array();

    public function date() {
        return $this->__date;
    }

    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        if(!empty($data['deposit'])) $this->setDeposit($data['deposit']);
        if(!empty($data['withdraw'])) $this->setWithdraw($data['withdraw']);
        if(!empty($data['quantity'])) $this->setQuantity($data['quantity']);

        if(!empty($this->getDate())) $this->__date = VSDateTime::createFromFormat(VSDateTime::DB_DATE, $this->getDate());

        return $this;
    }

    public function quantity() {
        return $this->__quantity;
    }

    public function setQuantity($quantity = 0) {
        $this->__quantity = $quantity;
        return $this;
    }

    public function withdraw() {
        return $this->__withdraw;
    }

    public function setWithdraw($withdraw = 0) {
        $this->__withdraw = $withdraw;
        return $this;
    }

    public function deposit() {
        return $this->__deposit;
    }

    public function setDeposit($deposit = 0) {
        $this->__deposit = $deposit;
        return $this;
    }

    public function trackingItems() {
        return $this->_trackingItems;
    }

    public function addTrackingItem(VSWarehouseTrackingItemEntity $trackingItem) {
        $this->_trackingItems[$trackingItem->getId()] = $trackingItem;

        return $this;
    }
}
