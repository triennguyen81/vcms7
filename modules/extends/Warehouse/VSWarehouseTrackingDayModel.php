<?php
/**
 * Class VSWarehouseTrackingDayModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Warehouse 1.0
 */

class VSWarehouseTrackingDayModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'warehouse_tracking_days';
    protected $_primaryKey = 'warehouse_tracking_days_id';
    protected $_fieldPrefix = 'warehouse_tracking_days_';

    private function __getLastRecordByTrackingTypeSQL($trackings = array(), $type = 'deposit') {
        return 'SELECT td.* FROM (
                SELECT * FROM '.$this->_tableName.'
                WHERE '.$this->_fieldPrefix.'tracking_id IN ('.VSString::implode(',', VSArray::keys($trackings)).')
                AND '.$this->_fieldPrefix.$type.' IS NOT NULL
                ORDER BY '.$this->_fieldPrefix.'date DESC, '.$this->_fieldPrefix.'created_at DESC
            ) td GROUP BY '.$this->_fieldPrefix.'tracking_id';
    }

    public function loadLastQuantity($trackings = array()) {
        if(empty($trackings)) return array();
        
        $sql = $this->__getLastRecordByTrackingTypeSQL($trackings, 'quantity');
        $data = $this->query($sql);

        $trackingDays = array();
        foreach($data as $row) {
            $trackingDay = $this->parseEntity($row);
            $trackingDays[$trackingDay->getId()] = $trackingDay;
            $trackings[$trackingDay->getTrackingId()]->addQuantityTrackingDay($trackingDay);
        }

        return $trackingDays;
    }

    public function loadLastDeposit($trackings = array()) {
        if(empty($trackings)) return array();

        $sql = $this->__getLastRecordByTrackingTypeSQL($trackings);
        $data = $this->query($sql);

        $trackingDays = array();
        foreach($data as $row) {
            $trackingDay = $this->parseEntity($row);
            $trackingDays[$trackingDay->getId()] = $trackingDay;
            $trackings[$trackingDay->getTrackingId()]->addDepositTrackingDay($trackingDay);
        }

        return $trackingDays;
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
