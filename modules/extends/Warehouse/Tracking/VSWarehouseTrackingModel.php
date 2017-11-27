<?php
/**
 * Class VSWarehouseTrackingModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseTrackingModel extends VSModelERP
{
    protected $_tableName   = TABLE_PREFIX . 'warehouse_trackings';
    protected $_primaryKey  = 'warehouse_trackings_id';
    protected $_fieldPrefix = 'warehouse_trackings_';

    protected $_tableTrackingTime  = TABLE_PREFIX . 'warehouse_tracking_times';
    protected $_prefixTrackingTime = 'warehouse_tracking_times_';

    protected $_tableTrackingItem  = TABLE_PREFIX . 'warehouse_tracking_items';
    protected $_prefixTrackingItem = 'warehouse_tracking_items_';

    public $modelTrackingItem = null;
    public $modelTrackingTime = null;

    /**
     * Remove a tracking by its id.
     * @param  integer $trackingId
     */
    public function remove($trackingId = 0)
    {
        parent::remove($trackingId);
        $sqlSelect = 'SELECT * FROM (
            SELECT tt.' . $this->_prefixTrackingTime . 'id FROM ' . $this->_tableTrackingTime . ' tt
            LEFT JOIN ' . $this->_tableTrackingItem . ' ti
                ON ti.' . $this->_prefixTrackingItem . 'tracking_time_id=tt.' . $this->_prefixTrackingTime . 'id
            WHERE ti.' . $this->_prefixTrackingItem . 'id IS NULL
        ) AS tti';

        $data            = $this->query($sqlSelect);
        $trackingTimeIds = [];
        foreach ($data as $row) {
            $trackingTimeIds[] = $row[$this->_prefixTrackingTime . 'id'];
        }

        // Then need to delete all tracking times that have no tracking items
        $sql = 'DELETE FROM ' . $this->_tableTrackingTime . '
            WHERE ' . $this->_prefixTrackingTime . 'id IN (?)';
        $result = $this->query($sql, array(VSString::implode(',', $trackingTimeIds)));

        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá theo dõi nguyên vật liệu',
                'warehouse_delete_tracking_error'
            );
        }
    }

    public function getItem($trackingId = 0, $reload = false)
    {
        $tracking = parent::getItem($trackingId, $reload);

        $modelProduct     = VSModel::load('Product');
        $modelProductUnit = VSModel::load($modelProduct, 'Unit');

        $unit = $modelProductUnit->getItem($tracking->getUnitId());
        $tracking->setUnit($unit);

        return $tracking;
    }
    /**
     * Update product data like title and sku to target product.
     * @param  VSProductEntity $product
     * @param  array           $data    [description]
     * @return boolean
     */
    public function updateProduct(VSProductEntity $product, $data = array())
    {
        if (empty($data)) {
            return true;
        }

        $sql = 'UPDATE ' . $this->_tableName . ' SET
            ' . $this->_fieldPrefix . 'product_title = ?,
            ' . $this->_fieldPrefix . 'product_sku = ?
            WHERE ' . $this->_fieldPrefix . 'product_id = ?';

        $result = $this->query($sql, array($data['title'], $data['sku'], $product->getId()));

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật sản phẩm', 'warehouse_tracking_product_update_error');
        }

        true;
    }

    /**
     * Check if there is any product is in targets by specified product id.
     * @param  integer  $productId
     * @return boolean
     */
    // public function hasProduct(VSProductEntity $product)
    // {
    //     return $this->count(
    //         $this->_fieldPrefix . 'product_id = ' . $product->getId()
    //     ) > 0;
    // }

    public function getStatisticByDateRange(VSDateTimeRange $dateRange, VSWarehouseEntity $warehouse = null)
    {
        $subConditions = array();

        $subConditions[] = '(tt.' . $this->_prefixTrackingTime . 'date
            BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format(VSDateTime::DB_DATE)) . '
            AND ' . $this->doQuote($dateRange->getEndDate()->format(VSDateTime::DB_DATE)) . ')';

        if (null !== $warehouse) {
            $subConditions[] = 'tt.' . $this->_prefixTrackingTime . 'warehouse_id = ' . $warehouse->getId();
        }

        $dataEvent = VSEvent::trigger('admin/warehouse/list');
        $filters   = array();
        foreach ($dataEvent as $data) {
            $filters = VSArray::merge($data, $filters);
        }

        if (!empty($filters['ids'])) {
            $subConditions[] = 'tt.' . $this->_prefixTrackingTime . 'warehouse_id IN(' . VSString::implode(',', $filters['ids']) . ')';
        }

        $sql = 'SELECT t.*, SUM(tti.deposit) AS deposit, SUM(tti.withdraw) AS withdraw
            FROM ' . $this->_tableName . ' t
            RIGHT JOIN (
            	SELECT
            		SUM(ti.' . $this->_prefixTrackingItem . 'deposit) AS deposit,
                    SUM(ti.' . $this->_prefixTrackingItem . 'withdraw) AS withdraw,
            		ti.' . $this->_prefixTrackingItem . 'tracking_id AS tracking_id
            	FROM ' . $this->_tableTrackingTime . ' tt
            	RIGHT JOIN ' . $this->_tableTrackingItem . ' ti
            		ON ti.' . $this->_prefixTrackingItem . 'tracking_time_id=tt.' . $this->_prefixTrackingTime . 'id
            	WHERE ' . VSString::implode(' AND ', $subConditions) . '
            	GROUP BY ti.' . $this->_prefixTrackingItem . 'tracking_id
            ) tti ON tti.tracking_id=t.' . $this->_primaryKey . '
            GROUP BY t.' . $this->_fieldPrefix . 'product_id';
        $data = $this->query($sql);

        $statistic = VSWarehouseStatistic::getInstance();
        $statistic->addWarehouse($warehouse);

        $unitIds          = array();
        $trackings        = array();
        $trackingEntities = array();
        foreach ($data as $row) {
            $trackingEntity                             = $this->parseEntity($row);
            $trackingEntities[$trackingEntity->getId()] = $trackingEntity;

            $tracking    = new VSWarehouseTracking($trackingEntity, $row);
            $trackings[] = $tracking;
            $unitIds[]   = $trackingEntity->getUnitId();
        }

        $this->modelTrackingItem->loadLastInventory($trackingEntities, $dateRange);
        $this->modelTrackingItem->loadLastQuantity($trackingEntities, $dateRange);

        $statistic->addTrackings($trackings);

        $modelProduct     = VSModel::load('Product');
        $modelProductUnit = VSModel::load($modelProduct, 'Unit');

        $units = $modelProductUnit->getByIds($unitIds);
        foreach ($trackings as $tracking) {
            if (!isset($units[$tracking->tracking()->getUnitId()])) {
                continue;
            }

            $tracking->tracking()->setUnit($units[$tracking->tracking()->getUnitId()]);
        }

        return $statistic;
    }

    /**
     * Update warehouse's goods quantity for warehouse auditing.
     * @param  VSWarehouseEntity $warehouse
     * @param  array             $data
     * @throws VSException
     */
    public function updateQuantity(VSWarehouseEntity $warehouse, $data = array())
    {
        // Parsing date
        $date = $this->parseInputDate($data['date']);
        // Load product model
        $modelProduct = VSModel::load('Product');
        $userId       = $this->_getCreatorId();

        $count             = 0;
        $dataTrackingItems = array();
        // For old trackings
        foreach ($data['trackings'] as $trackingId => $dataTracking) {
            // Just ignore if quantity is empty
            $quantity = $dataTracking['quantity'];
            if (empty($quantity)) {
                continue;
            }

            $trackingId = intval($trackingId);
            // Tracking id is not null
            // Make sure tracking is exist in system
            try {
                $tracking = parent::getItem($trackingId);
                // Ignore if tracking status is disabled
                if ($tracking->getStatus() == 0) {
                    VSAlert::setWarning(VSString::format(
                        $this->lang->t('warehouse_tracking_quantity_disabled', 'Nguyên liệu <b>%s</b> đang ở trạng thái vô hiệu hoá nên không thể ghi nhận tồn kho'),
                        $tracking->getProductTitle()
                    ));
                    continue;
                }

                // If there is tracking record and not disabled
                $trackingId = $tracking->getId();
                $inventory  = $tracking->getInventory();
                // Update new quantity, for quantity update this must be overwrited
                // No update here anymore, new version using system tracking to compare
                // $this->updateField($trackingId, 'inventory', $quantity);
            } catch (VSException $e) {
                // Notify errors
                VSAlert::setErrors($e->message());
                continue;
            }

            $dataTrackingItems[] = array(
                'tracking_id' => $trackingId,
                'quantity'    => $quantity,
                'inventory'   => $inventory,
                'date'        => $date->format(VSDateTime::DB_DATE),
            );

            $count++;
        }

        // For new trackings
        foreach ($data['product_ids'] as $key => $productId) {
            // Just ignore if quantity is empty
            $quantity = $data['quantities'][$key];
            if (empty($quantity)) {
                continue;
            }

            $trackingId = intval($trackingId);
            // Tracking doesn't existed yet
            $unitId    = $modelProduct->getUnitId($data['units'][$key]);
            $productId = $data['product_ids'][$key];
            // Check if warehouse has tracking by warehouse id, product id, unit id
            $tracking = $this->has($warehouse->getId(), $productId, $unitId);
            if (false === $tracking) {
                // If there is no tracking recored in warehouse yet, create it
                $product    = $modelProduct->getItem($productId);
                $trackingId = $this->add(array(
                    'creator_id'    => $userId,
                    'warehouse_id'  => $warehouse->getId(),
                    'product_id'    => $product->getId(),
                    'product_title' => $product->getTitle(),
                    'product_sku'   => $product->getSku(),
                    'unit_id'       => $unitId,
                    'inventory'     => $quantity, // The intial quantity will be equal to deposit quantity
                    'status'        => 1,
                ));

                $inventory = $quantity;
            } else {
                // If there is tracking record
                $trackingId = $tracking->getId();
                $inventory  = $tracking->getInventory();
                // Re-enable if status is disabled
                if ($tracking->getStatus() == 0) {
                    $this->updateField($trackingId, 'status', 1);
                }
            }

            $dataTrackingItems[] = array(
                'tracking_id' => $trackingId,
                'quantity'    => $quantity,
                'inventory'   => $inventory,
                'date'        => $date->format(VSDateTime::DB_DATE),
            );

            $count++;
        }

        if ($count === 0) {
            throw new VSException('Không có hạng mục sản phẩm nào được nhập vào kho hàng', 'warehouse_deposit_empty');
        }

        // Tracking time have to be placed here to prevent empty tracking items inserted
        $trackingTimeId = $this->modelTrackingTime->add(array(
            'warehouse_id' => $warehouse->getId(),
            'user_id'      => $userId,
            'date'         => $date->format(VSDateTime::DB_DATE),
            'note'         => $data['note'],
        ));

        foreach ($dataTrackingItems as $dataTrackingItem) {
            $dataTrackingItem['tracking_time_id'] = $trackingTimeId;
            $this->modelTrackingItem->add($dataTrackingItem);
        }
    }

    /**
     * Withdraw goods from warehouse.
     * @param  VSWarehouseEntity $warehouse
     * @param  array             $data
     * @throws VSException
     */
    public function withdraw(VSWarehouseEntity $warehouse, $data = array())
    {
        // Parsing date
        $date = $this->parseInputDate($data['date']);

        // Load product model
        $modelProduct = VSModel::load('Product');
        $userId       = $this->_getCreatorId();
        // Load target model
        $modelTarget = VSModel::load('Warehouse','Target/TargetWeekdays');

        $count                  = 0;
        $dataTrackingItems      = array();
        $isWarehouseNeededToOrder = $warehouse->isNeededToOrder();
        // Update the old tracking
        // For withdrawing, not allow add new tracking
        // because we need to compare with current inventory with withdrawal quantity
        foreach ($data['withdraw'] as $trackingId => $dataTracking) {
            // Just ignore if deposit is empty
            $withdraw = intval($dataTracking['quantity']);
            if (empty($withdraw)) {
                continue;
            }

            $trackingId = intval($trackingId);
            // Tracking id is not null
            // Make sure tracking is exist in system
            try {
                $tracking = parent::getItem($trackingId);
                // Ignore if tracking status is disabled
                if ($tracking->getStatus() == 0) {
                    VSAlert::setWarning(VSString::format(
                        $this->lang->t('warehouse_tracking_withdraw_disabled', 'Nguyên liệu <b>%s</b> đang ở trạng thái vô hiệu hoá nên không thể ghi nhận xuất kho'),
                        $tracking->getProductTitle()
                    ));

                    continue;
                }

                if ($tracking->getInventory() < $withdraw) {
                    VSAlert::setWarning(VSString::format(
                        $this->lang->t('warehouse_tracking_withdraw_over', 'Nguyên liệu <b>%s</b> không đủ số lượng tồn kho để xuất kho với số lượng %d. Số lượng tồn kho hiện tại là <b>%d</b>'),
                        $tracking->getProductTitle(), $withdraw, $tracking->getInventory()
                    ));

                    continue;
                }

                $dataTracking = [];
                // Update new quantity
                $dataTracking['inventory'] = $inventory = $tracking->getInventory() - $withdraw;

                // Re-enable if status is disabled
                if ($tracking->getStatus() == 0) {
                    $dataTracking['status'] = 1;
                }

                // Edit if data is not empty
                if (empty($dataTracking)) {
                    continue;
                }

                $tracking = $this->edit($trackingId, $dataTracking);
                // Check to change warehouse order status
                // Only check if warehouse is at no needed to order state
                if(false === $isWarehouseNeededToOrder) {
                    $modelTarget->loadByTracking($tracking);
                    if($tracking->isNeededOrder($warehouse->getBenchmarkDays())) {
                        $modelWarehouse = VSModel::load('Warehouse');
                        $modelWarehouse->updateField($warehouse->getId(),'needed_order', 1);
                        $isWarehouseNeededToOrder = true;
                    }
                }
            } catch (VSException $e) {
                // Notify errors
                VSAlert::setErrors($e->message());
                continue;
            }

            $dataTrackingItems[] = array(
                'tracking_id' => $trackingId,
                'withdraw'    => $withdraw,
                'inventory'   => $inventory,
                'date'        => $date->format(VSDateTime::DB_DATE),
            );

            $count++;
        }

        if ($count === 0) {
            throw new VSException('Không có nguyên vật liệu nào được nhập để xuất hàng', 'warehouse_withdraw_empty');
        }

        // Tracking time have to be placed here to prevent empty tracking items inserted
        $trackingTimeId = $this->modelTrackingTime->add(array(
            'warehouse_id' => $warehouse->getId(),
            'user_id'      => $userId,
            'date'         => $date->format(VSDateTime::DB_DATE),
            'note'         => $data['note'],
        ));

        foreach ($dataTrackingItems as $dataTrackingItem) {
            $dataTrackingItem['tracking_time_id'] = $trackingTimeId;
            $this->modelTrackingItem->add($dataTrackingItem);
        }
    }

    /**
     * Deposit goods to warehouse.
     * @param  VSWarehouseEntity $warehouse
     * @param  array             $data
     * @throws VSException
     */
    public function deposit(VSWarehouseEntity $warehouse, $data = array())
    {
        // Parsing date
        $date = $this->parseInputDate($data['date']);

        // Load product model
        $modelProduct = VSModel::load('Product');
        $userId       = $this->_getCreatorId();
        // Load target model
        $modelTarget = VSModel::load('Warehouse','Target/TargetWeekdays');

        $count             = 0;
        $dataTrackingItems = array();
        $isWarehouseNeededToOrder = $warehouse->isNeededToOrder();
        // For old tracking
        foreach ($data['deposit'] as $trackingId => $dataTracking) {
            // Just ignore if deposit is empty
            $deposit = $dataTracking['quantity'];
            if (empty($deposit)) {
                continue;
            }

            $trackingId = intval($trackingId);
            // Tracking id is not null
            // Make sure tracking is exist in system
            try {
                $tracking = parent::getItem($trackingId);
                // Ignore if tracking status is disabled
                if ($tracking->getStatus() == 0) {
                    VSAlert::setWarning(VSString::format(
                        $this->lang->t('warehouse_tracking_deposit_disabled', 'Nguyên liệu <b>%s</b> đang ở trạng thái <b>vô hiệu hoá</b> nên không thể ghi nhận nhập kho'),
                        $tracking->getProductTitle()
                    ));
                    continue;
                }

                // Update new inventory
                $inventory = $tracking->getInventory() + $deposit;

                // Update new quantity
                $this->updateField($trackingId, 'inventory', $inventory);
                // Check to change warehouse order status
                // Only check if warehouse is at needed to order state
                if(true === $isWarehouseNeededToOrder) {
                    // Update new inventory for tracking
                    $tracking->setInventory($inventory);
                    $modelTarget->loadByTracking($tracking);
                    if(!$tracking->isNeededOrder($warehouse->getBenchmarkDays())) {
                        $modelWarehouse = VSModel::load('Warehouse');
                        $modelWarehouse->updateField($warehouse->getId(),'needed_order', 0);
                        $isWarehouseNeededToOrder = false;
                    }
                }
            } catch (VSException $e) {
                // Notify errors
                VSAlert::setErrors($e->message());
                continue;
            }

            $dataTrackingItems[] = array(
                'tracking_id' => $trackingId,
                'deposit'     => $deposit,
                'inventory'   => $inventory,
                'date'        => $date->format(VSDateTime::DB_DATE),
            );

            $count++;
        }

        // For new tracking
        foreach ($data['product_ids'] as $key => $productId) {
            // Just ignore if deposit is empty
            $deposit = $data['deposits'][$key];
            if (empty($deposit)) {
                continue;
            }

            $trackingId = intval($trackingId);
            // Tracking doesn't existed yet
            $unitId = $modelProduct->getUnitId($data['units'][$key]);
            // Check if warehouse has tracking by warehouse id, product id, unit id
            $tracking = $this->has($warehouse->getId(), $productId, $unitId);
            if (false === $tracking) {
                // If there is no tracking recored in warehouse yet, create it
                $product    = $modelProduct->getItem($productId);
                $inventory  = $deposit; // The intial quantity will be equal to deposit quantity
                $trackingId = $this->add(array(
                    'creator_id'    => $userId,
                    'warehouse_id'  => $warehouse->getId(),
                    'product_id'    => $product->getId(),
                    'product_title' => $product->getTitle(),
                    'product_sku'   => $product->getSku(),
                    'unit_id'       => $unitId,
                    'inventory'     => $inventory,
                    'status'        => 1,
                ));
            } else {
                // If there is tracking record
                $trackingId   = $tracking->getId();
                $dataTracking = [];
                // Update new quantity
                $dataTracking['inventory'] = $inventory = $tracking->getInventory() + $deposit;

                // Re-enable if status is disabled
                if ($tracking->getStatus() == 0) {
                    $dataTracking['status'] = 1;
                }

                // Edit if data is not empty
                if (empty($dataTracking)) continue;

                $tracking = $this->edit($trackingId, $dataTracking);

                // Only check if warehouse is at needed to order state
                if(true === $isWarehouseNeededToOrder) {
                    // Update new inventory for tracking
                    $tracking->setInventory($inventory);
                    $modelTarget->loadByTracking($tracking);
                    if(!$tracking->isNeededOrder($warehouse->getBenchmarkDays())) {
                        $modelWarehouse = VSModel::load('Warehouse');
                        $modelWarehouse->updateField($warehouse->getId(),'needed_order', 0);
                        $isWarehouseNeededToOrder = false;
                    }
                }
            }

            $dataTrackingItems[] = array(
                'tracking_id' => $trackingId,
                'deposit'     => $deposit,
                'inventory'   => $inventory,
                'date'        => $date->format(VSDateTime::DB_DATE),
            );

            $count++;
        }

        if ($count === 0) {
            throw new VSException('Không có hạng mục sản phẩm nào được nhập vào kho hàng', 'warehouse_deposit_empty');
        }

        // Tracking time have to be placed here to prevent empty tracking items inserted
        $trackingTimeId = $this->modelTrackingTime->add(array(
            'warehouse_id' => $warehouse->getId(),
            'deliver_id'   => empty($data['deliver_id']) ? null : $data['deliver_id'],
            'user_id'      => $this->_getCreatorId(),
            'date'         => $date->format(VSDateTime::DB_DATE),
            'note'         => $data['note'],
        ));

        foreach ($dataTrackingItems as $dataTrackingItem) {
            $dataTrackingItem['tracking_time_id'] = $trackingTimeId;
            $this->modelTrackingItem->add($dataTrackingItem);
        }
    }

    /**
     * Load all trackings of a warehouse.
     * @param  VSWarehouseEntity $warehouse
     * @return array - List of product trackings in warehouse.
     */
    public function loadByWarehouse($warehouse)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'warehouse_id' => $warehouse->getId(),
        ));

        if (empty($data)) {
            return array();
        }

        $trackings = array();
        $unitIds   = array();
        foreach ($data as $row) {
            $tracking                      = $this->parseEntity($row);
            $trackings[$tracking->getId()] = $tracking;
            $unitIds[]                     = $tracking->getUnitId();
        }

        $modelProduct     = VSModel::load('Product');
        $modelProductUnit = VSModel::load($modelProduct, 'Unit');

        $units = $modelProductUnit->getByIds($unitIds);
        foreach ($trackings as $tracking) {
            if (!isset($units[$tracking->getUnitId()])) {
                continue;
            }

            $tracking->setUnit($units[$tracking->getUnitId()]);
        }

        $warehouse->addTrackings($trackings);

        return $trackings;
    }

    /**
     * Check if a warehouse has tracking for a product by its id together with unit id.
     * @param  integer $warehouseId
     * @return mixed - FALSE if not exist, otherwise warehouse tracking entity.
     */
    public function has($warehouseId = 0, $productId = 0, $unitId = 0)
    {
        if (empty($warehouseId) || empty($productId) || empty($unitId)) {
            return false;
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'warehouse_id' => intval($warehouseId),
            $this->_fieldPrefix . 'product_id'   => intval($productId),
            $this->_fieldPrefix . 'unit_id'      => intval($unitId),
        ));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity(VSArray::first($data));
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        $this->modelTrackingItem = VSModel::load($this, 'TrackingItem');
        $this->modelTrackingTime = VSModel::load($this, 'TrackingTime');
    }

    public function getAll($filters = array())
    {
        $data = $this->get(array(), array());
        return $this->parseEntities($data);
    }
}
