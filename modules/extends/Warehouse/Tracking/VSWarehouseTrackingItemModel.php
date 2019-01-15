<?php
/**
 * Class VSWarehouseTrackingItemModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseTrackingItemModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'warehouse_tracking_items';
    protected $_primaryKey  = 'warehouse_tracking_items_id';
    protected $_fieldPrefix = 'warehouse_tracking_items_';

    protected $_tableTrackingTime  = TABLE_PREFIX . 'warehouse_tracking_times';
    protected $_prefixTrackingTime = 'warehouse_tracking_times_';

    /**
     * Update a tracking item.
     * This will also update all inventory of later item have same tracking.
     * @param  integer $trackingItemId
     * @param  array   $data
     * @return VSWarehouseTrackingItemEntity
     */
    public function edit($trackingItemId = 0, $data = array())
    {
        // Get item for history
        $item             = $this->getItem($trackingItemId);
        $inventorySurplus = (intval($data['deposit']) - $item->getDeposit())
             - (intval($data['withdraw']) - $item->getWithdraw());
        $data['inventory'] = $item->getInventory() + $inventorySurplus;
        // Updating specified record
        parent::edit($trackingItemId, $data);
        // Now synchronize the inventory of later record with same tracking
        $sqlUpdate = 'UPDATE ' . $this->_tableName . '
            SET ' . $this->_fieldPrefix . 'inventory = ' . $this->_fieldPrefix . 'inventory + (?)
            WHERE ' . $this->_fieldPrefix . 'tracking_id = ?
            AND ' . $this->_fieldPrefix . 'date > ?
            AND ' . $this->_fieldPrefix . 'created_at > ?';

        $result = $this->query($sqlUpdate, array(
            $inventorySurplus, $item->getTrackingId(), $item->getDate(), $item->getCreatedAt(),
        ));

        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình cập nhật dữ liệu', 'warehouse_tracking_item_edit_error'
            );
        }

        $item = $this->parseEntity($data, $this->_fieldPrefix);

        return $item;
    }

    /**
     * Get a tracking item. This will also load tracking time for the item.
     * @param  integer $trackingItemId
     * @param  boolean $reload
     * @return VSWarehouseTrackingItemEntity
     */
    public function getItem($trackingItemId = 0, $reload = false)
    {
        $item = parent::getItem($trackingItemId, $reload);
        // Delete tracking time if it's has no item
        $modelTrackingTime = VSModel::load($this, 'TrackingTime');
        $trackingTime      = $modelTrackingTime->getItem($item->getTrackingTimeId());
        $item->setTrackingTime($trackingTime);

        return $item;
    }

    /**
     * Remove a tracking item.
     * @param  integer $itemId
     * @return VSWarehouseTrackingItemEntity
     */
    public function remove($itemId = 0)
    {
        $item = parent::remove($itemId);

        $balance    = intval($item->getWithdraw()) - intval($item->getDeposit());
        // Update all inventory of later items
        $sqlBalance = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'tracking_id = ' . $item->getTrackingId() . '
            AND ' . $this->_fieldPrefix . 'date >= ' . $this->doQuote($item->getDate()) . '
            AND ' . $this->_fieldPrefix . 'created_at > ' . $this->doQuote($item->getCreatedAt());
        $data = $this->query($sqlBalance);

        foreach ($data as $row) {
            $laterItem     = $this->parseEntity($row);
            $itemInventory = $laterItem->getInventory() + $balance;
            if ($itemInventory < 0) {
                $itemInventory = 0;
            }

            $this->updateField($laterItem->getId(), 'inventory', $itemInventory);
        }

        // Load tracking and set it for item
        $modelTracking = VSModel::load($this, 'Tracking');
        $tracking      = $modelTracking->getItem($item->getTrackingId());

        // Delete tracking time if it's has no item
        $modelTrackingTime = VSModel::load($this, 'TrackingTime');

        if (!$modelTrackingTime->hasItemById($item->getTrackingTimeId())) {
            $modelTrackingTime->remove($item->getTrackingTimeId());

            $modelTracking->updateField($tracking->getId(), 'inventory', 0);
            $tracking = $modelTracking->getItem($tracking->getId(),true);
        } else {
            $trackingInventory = $tracking->getInventory() + $balance;
            if($trackingInventory < 0) $trackingInventory = 0;

            $modelTracking->updateField($tracking->getId(), 'inventory', $trackingInventory);

            $tracking->setInventory($trackingInventory);
        }

        $item->setTracking($tracking);

        return $item;
    }

    private function __getLastRecordByTrackingTypeSQL($trackings = array(), $type = 'deposit', VSDateTimeRange $dateRange = null)
    {
        $dateRangeCondition = '';
        if (null !== $dateRange) {
            $dateRangeCondition = 'AND tt.' . $this->_prefixTrackingTime . 'date
            BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format(VSDateTime::DB_DATE)) . '
            AND ' . $this->doQuote($dateRange->getEndDate()->format(VSDateTime::DB_DATE));
        }

        $sql   = [];
        $count = 0;
        foreach ($trackings as $tracking) {
            $sql[] = 'SELECT * FROM ' . $this->_tableName . ' ti
                LEFT JOIN ' . $this->_tableTrackingTime . ' tt
                    ON tt.' . $this->_prefixTrackingTime . 'id = ti.' . $this->_fieldPrefix . 'tracking_time_id
                WHERE ti.' . $this->_fieldPrefix . 'tracking_id = ' . $tracking->getId() . '
                AND ti.' . $this->_fieldPrefix . $type . ' IS NOT NULL ' . $dateRangeCondition . '
                ORDER BY tt.' . $this->_prefixTrackingTime . 'date DESC, ' .
            $this->_prefixTrackingTime . 'created_at DESC
                LIMIT 0,1
                ';
            $count++;
        }

        return 'SELECT t.* FROM (' . VSString::implode(' UNION ', $sql, '(%s)') . ') t';
    }

    /**
     * Load last withdraw for each tracking.
     * @param  array  $trackings - List of VSWarehouseTrackingEntity.
     * @param  array $dateRange - Specified date range.
     * @return array - List of loaded VSWarehouseTrackingItemEntity.
     */
    public function loadLastWithdraw($trackings = array(), VSDateTimeRange $dateRange = null)
    {
        if (empty($trackings)) {
            return array();
        }

        $sql  = $this->__getLastRecordByTrackingTypeSQL($trackings, 'withdraw', $dateRange);
        $data = $this->query($sql);

        if (empty($data)) {
            return array();
        }

        $modelTrackingTime = VSModel::load($this, 'TrackingTime');
        $trackingItems     = array();
        foreach ($data as $row) {
            $trackingTime = $modelTrackingTime->parseEntity($row);
            $trackingItem = $this->parseEntity($row);
            $trackingItem->setTrackingTime($trackingTime);

            $trackingItems[$trackingItem->getId()] = $trackingItem;

            $trackings[$trackingItem->getTrackingId()]->addWithdrawTrackingItem($trackingItem);
        }

        return $trackingItems;
    }

    /**
     * Load last inventory for each tracking.
     * @param  array  $trackings - List of VSWarehouseTrackingEntity.
     * @param  array $dateRange - Specified date range.
     * @return array - List of loaded VSWarehouseTrackingItemEntity.
     */
    public function loadLastInventory($trackings = array(), VSDateTimeRange $dateRange = null)
    {
        if (empty($trackings)) {
            return array();
        }

        $sql  = $this->__getLastRecordByTrackingTypeSQL($trackings, 'inventory', $dateRange);
        $data = $this->query($sql);

        if (empty($data)) {
            return array();
        }

        $modelTrackingTime = VSModel::load($this, 'TrackingTime');
        $trackingItems     = array();
        foreach ($data as $row) {
            $trackingTime = $modelTrackingTime->parseEntity($row);
            $trackingItem = $this->parseEntity($row);
            $trackingItem->setTrackingTime($trackingTime);

            $trackingItems[$trackingItem->getId()] = $trackingItem;

            $trackings[$trackingItem->getTrackingId()]->addInventoryTrackingItem($trackingItem);
        }

        return $trackingItems;
    }

    /**
     * Load last quantity for each tracking.
     * @param  array  $trackings - List of VSWarehouseTrackingEntity.
     * @param  array $dateRange - Specified date range.
     * @return array - List of loaded VSWarehouseTrackingItemEntity.
     */
    public function loadLastQuantity($trackings = array(), VSDateTimeRange $dateRange = null)
    {
        if (empty($trackings)) {
            return array();
        }

        $sql  = $this->__getLastRecordByTrackingTypeSQL($trackings, 'quantity', $dateRange);
        $data = $this->query($sql);

        if (empty($data)) {
            return array();
        }

        $modelTrackingTime = VSModel::load($this, 'TrackingTime');
        $trackingItems     = array();
        foreach ($data as $row) {
            $trackingTime = $modelTrackingTime->parseEntity($row);
            $trackingItem = $this->parseEntity($row);
            $trackingItem->setTrackingTime($trackingTime);

            $trackingItems[$trackingItem->getId()] = $trackingItem;

            $trackings[$trackingItem->getTrackingId()]->addQuantityTrackingItem($trackingItem);
        }

        return $trackingItems;
    }

    public function loadLastDeposit($trackings = array(), VSDateTimeRange $dateRange = null)
    {
        if (empty($trackings)) {
            return array();
        }

        $sql  = $this->__getLastRecordByTrackingTypeSQL($trackings, 'deposit', $dateRange);
        $data = $this->query($sql);

        $modelTrackingTime = VSModel::load($this, 'TrackingTime');
        $trackingItems     = array();
        foreach ($data as $row) {
            $trackingTime = $modelTrackingTime->parseEntity($row);
            $trackingItem = $this->parseEntity($row);
            $trackingItem->setTrackingTime($trackingTime);

            $trackingItems[$trackingItem->getId()] = $trackingItem;

            $trackings[$trackingItem->getTrackingId()]->addDepositTrackingItem($trackingItem);
        }

        return $trackingItems;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($filters = array())
    {
        // $elements = array();
        // $where    = array();
        // if (isset($filters['status']) && $filters['status'] === true) {
        //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        // }
        //
        // $elements['where'] = $where;
        //
        // $data     = $this->getPagingData($elements);
        // $this->_poss  = $this->parseEntities($data);
        //
        // return $this->_poss;
    }
}
