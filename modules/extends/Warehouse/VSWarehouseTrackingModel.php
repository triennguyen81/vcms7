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

class VSWarehouseTrackingModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'warehouse_trackings';
    protected $_primaryKey = 'warehouse_trackings_id';
    protected $_fieldPrefix = 'warehouse_trackings_';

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
