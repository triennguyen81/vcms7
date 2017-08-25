<?php
/**
 * Class VSWarehouseTrackingItemModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Warehouse 1.0
 */

class VSWarehouseTrackingItemModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'warehouse_tracking_items';
    protected $_primaryKey = 'warehouse_tracking_items_id';
    protected $_fieldPrefix = 'warehouse_tracking_items_';

    protected $_tableTrackingTime = TABLE_PREFIX.'warehouse_tracking_times';
    protected $_trackingTimePrefix = 'warehouse_tracking_times_';

    private function __getLastRecordByTrackingTypeSQL($trackings = array(), $type = 'deposit') {
        return 'SELECT td.* FROM (
                    SELECT tt.*, ti.* FROM '.$this->_tableName.' ti
                    LEFT JOIN '.$this->_tableTrackingTime.' tt
                    ON tt.'.$this->_trackingTimePrefix.'id=ti.'.$this->_fieldPrefix.'tracking_time_id
                    WHERE ti.'.$this->_fieldPrefix.'tracking_id IN ('.VSString::implode(',', VSArray::keys($trackings)).')
                    AND ti.'.$this->_fieldPrefix.$type.' IS NOT NULL
                    ORDER BY tt.'.$this->_trackingTimePrefix.'date DESC, '.$this->_trackingTimePrefix.'created_at DESC
                ) td GROUP BY '.$this->_fieldPrefix.'tracking_id';
    }

    public function loadLastQuantity($trackings = array()) {
        if(empty($trackings)) return array();

        $sql = $this->__getLastRecordByTrackingTypeSQL($trackings, 'quantity');
        $data = $this->query($sql);

        if(empty($data)) return array();

        $modelTrackingTime = VSModel::getInstance()->load($this,'TrackingTime');
        $trackingItems = array();
        foreach($data as $row) {
            $trackingTime = $modelTrackingTime->parseEntity($row);
            $trackingItem = $this->parseEntity($row);
            $trackingItem->setTrackingTime($trackingTime);

            $trackingItems[$trackingItem->getId()] = $trackingItem;

            $trackings[$trackingItem->getTrackingId()]->addQuantityTrackingItem($trackingItem);
        }

        return $trackingItems;
    }

    public function loadLastDeposit($trackings = array()) {
        if(empty($trackings)) return array();

        $sql = $this->__getLastRecordByTrackingTypeSQL($trackings);
        $data = $this->query($sql);

        $modelTrackingTime = VSModel::getInstance()->load($this,'TrackingTime');
        $trackingItems = array();
        foreach($data as $row) {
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
        // $data     = $this->getPaging($elements);
        // $this->_poss  = $this->parseEntities($data);
        //
        // return $this->_poss;
    }
}
