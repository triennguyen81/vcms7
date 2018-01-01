<?php
/**
 * Class VSWarehouseModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

require_once __DIR__.DS.'VSWarehouseStatistic'.PHP_EXT;

class VSWarehouseModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'warehouses';
    protected $_primaryKey = 'warehouses_id';
    protected $_fieldPrefix = 'warehouses_';

    /**
     * Check if a warehouse status to see if it need to order materials.
     * @param  VSWarehouseEntity $warehouse - A warehouse to check.
     * @return boolean
     */
    public function checkOrderStatus(VSWarehouseEntity $warehouse) {

    }
    /**
     * Suggesting warehouse by keyword.
     * @param  string  $keyword
     * @param  string  $ignoreIds
     * @param  integer $limit
     * @return array - List of VSWarehouseEntity
     */
    public function suggest($keyword = '', $filters = array()) {
        if(empty($keyword)) return array();

        $conditions = [];
        $conditions[] = $this->_fieldPrefix.'title LIKE ('.$this->doQuote('%'.$keyword.'%').')
            AND '.$this->_fieldPrefix.'is_deleted = 0
            AND '.$this->_fieldPrefix.'status = 1';

        if(!empty($filters['ignore_ids'])) {
            $conditions[] = $this->_primaryKey.' NOT IN('.VSString::implode(',', $filters['ignore_ids']).')';
        }

        if(!empty($filters['ids'])) {
            $conditions[] = $this->_primaryKey.' IN('.VSString::implode(',', $filters['ids']).')';
        }

        $sql = 'SELECT * FROM '.$this->_tableName.' WHERE '.VSString::implode(' AND ', $conditions).' LIMIT 0,'.$limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Check if a warehouse existed by its id.
     * @param  integer $warehouseId
     * @return mixed - FALSE if not exist, otherwise warehouse entity.
     */
    public function hasId($warehouseId = 0) {
        $data = $this->get(array(), array(
            $this->_primaryKey => intval($warehouseId)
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
        $conditions = array();
        if (isset($filters['status']) && $filters['status'] === true) {
            $conditions[] = $this->_fieldPrefix . 'status = 1';
        }


        if(!empty($filters['ids'])) {
            $conditions[] = $this->_primaryKey.' IN ('.VSString::implode(',', $filters['ids']).')';
        }

        // Make status condition default is enabled filter.
        if (!isset($filters['status'])) {
            $conditions[] = $this->_fieldPrefix.'status = 1';
        } elseif($filters['status'] !== 'all') {
            $conditions[] = $this->_fieldPrefix.'status = '.intval($filters['status']);
            unset($filters['status']);
        }

        // Make deleted condition default is not deleted filter.
        if (!isset($filters['is_deleted'])) {
            $conditions[] = $this->_fieldPrefix.'is_deleted = 0';
        } elseif($filters['is_deleted'] !== 'all') {
            $conditions[] = $this->_fieldPrefix.'is_deleted = '.intval($filters['is_deleted']);
            unset($filters['is_deleted']);
        }

        $sql = 'SELECT * FROM '.$this->_tableName;
        if(!empty($conditions)) {
            $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY '.$this->_fieldPrefix.'title';

        $data     = $this->query($sql);

        $warehouses = array();
        $creatorIds = array();
        foreach($data as $row) {
            $warehouse = $this->parseEntity($row);
            $warehouses[$warehouse->getId()] = $warehouse;
            $creatorIds[] = $warehouse->getCreatorId();
        }

        $modelAdmin = VSModel::load('Admin');
        $creators = $modelAdmin->getByIds($creatorIds);
        foreach($warehouses as $warehouse) {
            if(!isset($creators[$warehouse->getCreatorId()])) continue;
            $warehouse->setCreator($creators[$warehouse->getCreatorId()]);
        }

        return $warehouses;
    }
}
