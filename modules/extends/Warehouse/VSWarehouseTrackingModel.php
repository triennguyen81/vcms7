<?php
/**
 * Class VSWarehouseTrackingModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Warehouse 1.0
 */

class VSWarehouseTrackingModel extends VSModelERP {
    protected $_tableName  = TABLE_PREFIX . 'warehouse_trackings';
    protected $_primaryKey = 'warehouse_trackings_id';
    protected $_fieldPrefix = 'warehouse_trackings_';

    public $modelTrackingItem = null;
    public $modelTrackingTime = null;

    public function updateQuantity(VSWarehouseEntity $warehouse, $data = array()) {
        if(empty($data) || empty($data['tracking_ids'])) {
            throw new VSException(__METHOD__.' - Data is empty to update quantity');
        }
        // Load product model
        $modelProduct = VSModel::getInstance()->load('Product');

        $count = 0;
        $dataTrackingItems = array();
        foreach($data['tracking_ids'] as $key => $trackingId) {
            // Just ignore if quantity is empty
            $quantity = $data['quantities'][$key];
            if(empty($quantity)) continue;

            $trackingId = intval($trackingId);
            // Make sure tracking is exist in system
            try {
                $tracking = parent::getItem($trackingId);
                // Ignore if tracking status is disabled
                if($tracking->getStatus() == 0) continue;

                // If there is tracking record and not disabled
                $trackingId = $tracking->getId();
                // Update new quantity, for quantity update this must be overwrited
                $this->updateField($trackingId, 'quantity', $quantity);
            }
            catch(VSException $e) {
                // Notify errors
                VSAlert::setErrors($e->message());
                continue;
            }

            $dataTrackingItems[] = array(
                'tracking_id' => $trackingId,
                'quantity' => $quantity
            );

            $count++;
        }

        if($count === 0) {
            throw new VSException('Không có hạng mục sản phẩm nào được nhập vào kho hàng', 'warehouse_deposit_empty');
        }

        // Parsing date
        $date = $this->parseInputDate($data['date']);

        // Tracking time have to be placed here to prevent empty tracking items inserted
        $trackingTimeId = $this->modelTrackingTime->add(array(
            'warehouse_id' => $warehouseId,
            'deliver_id' => $data['deliver_id'],
            'user_id' => $this->_getCreatorId(),
            'date' => $date->format('Y-m-d'),
            'note' => $data['note']
        ));

        foreach($dataTrackingItems as $dataTrackingItem) {
            $dataTrackingItem['tracking_time_id'] = $trackingTimeId;
            $this->modelTrackingItem->add($dataTrackingItem);
        }
    }

    public function deposit(VSWarehouseEntity $warehouse, $data = array()) {
        if(empty($data) || empty($data['tracking_ids'])) {
            throw new VSException(__METHOD__.' - Data is empty to deposit');
        }
        // Load product model
        $modelProduct = VSModel::getInstance()->load('Product');

        $count = 0;
        $dataTrackingItems = array();
        foreach($data['tracking_ids'] as $key => $trackingId) {
            // Just ignore if deposit is empty
            $deposit = $data['deposits'][$key];
            if(empty($deposit)) continue;

            $trackingId = intval($trackingId);
            if($trackingId > 0) {
                // Tracking id is not null
                // Make sure tracking is exist in system
                try {
                    $tracking = parent::getItem($trackingId);
                    // Ignore if tracking status is disabled
                    if($tracking->getStatus() == 0) continue;
                }
                catch(VSException $e) {
                    // Notify errors
                    VSAlert::setErrors($e->message());
                    continue;
                }
            }
            else {
                // Tracking doesn't existed yet
                $unitId = $modelProduct->getUnitId($data['units'][$key]);
                $productId = $data['product_ids'][$key];
                // Check if warehouse has tracking by warehouse id, product id, unit id
                $tracking = $this->has($warehouse->getId(), $productId, $unitId);
                if(false === $tracking) {
                    // If there is no tracking recored in warehouse yet, create it
                    $product = $modelProduct->getItem($productId);
                    $trackingId = $this->add(array(
                        'creator_id' => $this->_getCreatorId(),
                        'warehouse_id' => $warehouse->getId(),
                        'product_id' => $product->getId(),
                        'product_title' => $product->getTitle(),
                        'product_sku' => $product->getSku(),
                        'unit_id' => $unitId,
                        'quantity' => $deposit, // The intial quantity will be equal to deposit quantity
                        'status' => 1
                    ));
                }
                else {
                    // If there is tracking record
                    $trackingId = $tracking->getId();
                    $dataTracking = array();
                    // Update new quantity
                    if(!empty($quantity)) $dataTracking['quantity'] = $tracking->getQuantity()+$deposit;
                    // Re-enable if status is disabled
                    if($tracking->getStatus() == 0) $dataTracking['status'] = 1;
                    // Edit if data is not empty
                    if(!empty($dataTracking)) $this->edit($trackingId, $dataTracking);
                }
            }

            $dataTrackingItems[] = array(
                'user_id' => $this->_getCreatorId(),
                'tracking_id' => $trackingId,
                'deposit' => $deposit
            );

            $count++;
        }

        if($count === 0) {
            throw new VSException('Không có hạng mục sản phẩm nào được nhập vào kho hàng', 'warehouse_deposit_empty');
        }

        // Parsing date
        $date = $this->parseInputDate($data['date']);

        // Tracking time have to be placed here to prevent empty tracking items inserted
        $trackingTimeId = $this->modelTrackingTime->add(array(
            'warehouse_id' => $warehouseId,
            'deliver_id' => $data['deliver_id'],
            'user_id' => $this->_getCreatorId(),
            'date' => $date->format('Y-m-d'),
            'note' => $data['note']
        ));

        foreach($dataTrackingItems as $dataTrackingItem) {
            $dataTrackingItem['tracking_time_id'] = $trackingTimeId;
            $this->modelTrackingItem->add($dataTrackingItem);
        }
    }
    /**
     * Load all trackings of a warehouse.
     * @param  VSWarehouseEntity $warehouse
     * @return array - List of product trackings in warehouse.
     */
    public function loadByWarehouse($warehouse) {
        $data = $this->get(array(), array(
            $this->_fieldPrefix.'warehouse_id' => $warehouse->getId()
        ));

        if(empty($data)) return array();

        $trackings = array();
        $unitIds = array();
        foreach($data as $row) {
            $tracking = $this->parseEntity($row);
            $trackings[$tracking->getId()] = $tracking;
            $unitIds[] = $tracking->getUnitId();
        }

        $modelProduct = VSModel::getInstance()->load('Product');
        $modelProductUnit = VSModel::getInstance()->load($modelProduct,'Unit');

        $units = $modelProductUnit->getByIds($unitIds);
        foreach($trackings as $tracking) {
            if(!isset($units[$tracking->getUnitId()])) continue;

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
    public function has($warehouseId = 0, $productId = 0, $unitId = 0) {
        if(empty($warehouseId) || empty($productId) || empty($unitId)) return false;

        $data = $this->get(array(), array(
            $this->_fieldPrefix.'warehouse_id' => intval($warehouseId),
            $this->_fieldPrefix.'product_id' => intval($productId),
            $this->_fieldPrefix.'unit_id' => intval($unitId)
        ));

        if(empty($data)) return false;

        return $this->parseEntity(VSArray::first($data));
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        $this->modelTrackingItem = VSModel::getInstance()->load($this,'TrackingItem');
        $this->modelTrackingTime = VSModel::getInstance()->load($this,'TrackingTime');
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
        // $data     = $this->getPaging($elements);
        // $this->_poss  = $this->parseEntities($data);
        //
        // return $this->_poss;
    }
}
