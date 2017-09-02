<?php
/**
 * Class VSWarehouseTrackingTimeEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse
 */

class VSWarehouseTrackingTimeEntity extends VSEntity {
    protected $_trackingItems = array();

    public function trackingItems() {
        return $this->_trackingItems;
    }

    public function addTrackingItem(VSWarehouseTrackingItemEntity $trackingItem) {
        $this->_trackingItems[$trackingItem->getId()] = $trackingItem;

        return $this;
    }
}
