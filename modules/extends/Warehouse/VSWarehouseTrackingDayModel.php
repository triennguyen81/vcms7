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
