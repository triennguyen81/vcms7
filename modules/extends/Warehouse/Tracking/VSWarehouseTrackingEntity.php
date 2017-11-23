<?php
/**
 * Class VSWarehouseTrackingEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseTrackingEntity extends VSEntity
{
    private $__unit                   = null;
    private $__depositTrackingItems   = array();
    private $__quantityTrackingItems  = array();
    private $__withdrawTrackingItems  = array();
    private $__inventoryTrackingItems = array();
    private $__weekdaysTarget         = null;

    public function isNeededOrder($totalDays = 0)
    {
        if (null == $this->__weekdaysTarget) {
            return false;
        }

        $neededQuantity = $this->__weekdaysTarget->getNeededOrderQuantity($totalDays);

        return $this->getQuantity() < $neededQuantity;
    }

    public function getNeededQuantity($totalDays = 0)
    {
        if (null == $this->__weekdaysTarget) {
            return 0;
        }

        return $this->__weekdaysTarget->getNeededOrderQuantity($totalDays);
    }

    public function getNeededOrderQuantity($totalDays = 0)
    {
        $neededQuantity = $this->getNeededQuantity($totalDays);
        return max(0, $neededQuantity - $this->getInventory());
    }

    public function weekdaysTarget()
    {
        return $this->__weekdaysTarget;
    }

    public function setWeekdaysTarget(VSWarehouseTargetWeekdaysEntity $weekdaysTarget)
    {
        $this->__weekdaysTarget = $weekdaysTarget;
        return $this;
    }

    public function inventoryTrackingItems()
    {
        return $this->__inventoryTrackingItems;
    }

    public function addInventoryTrackingItem($trackingItem)
    {
        $this->__inventoryTrackingItems[$trackingItem->getId()] = $trackingItem;
    }

    public function withdrawTrackingItems()
    {
        return $this->__withdrawTrackingItems;
    }

    public function addWithdrawTrackingItem($trackingItem)
    {
        $this->__withdrawTrackingItems[$trackingItem->getId()] = $trackingItem;
    }

    public function quantityTrackingItems()
    {
        return $this->__quantityTrackingItems;
    }

    public function addQuantityTrackingItem($trackingItem)
    {
        $this->__quantityTrackingItems[$trackingItem->getId()] = $trackingItem;
    }

    public function depositTrackingItems()
    {
        return $this->__depositTrackingItems;
    }

    public function addDepositTrackingItem($trackingItem)
    {
        $this->__depositTrackingItems[$trackingItem->getId()] = $trackingItem;
    }

    public function unit()
    {
        return $this->__unit;
    }

    public function setUnit($unit)
    {
        $this->__unit = $unit;
    }
}
