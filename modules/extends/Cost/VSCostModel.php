<?php
/**
 * Class VSCostModel
 */

class VSCostModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'costs';
    protected $_primaryKey = 'costs_id';
    protected $_costs = array();
    protected $_fieldPrefix      = 'costs_';
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSCostEntity');
    }

    public function getAll() {

        $costsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($costsData as $k => $v) {
            $costItem = clone $this->_entity->init($v);
            $this->_costs[$costItem->getId()] = $costItem;
        }
        return $this->_costs;
    }

    public function getByIds($listIds = array())
    {
        if (empty($listIds)) {
            return array();
        }

        $sqlString = 'SELECT * '.
        'FROM ' . $this->_tableName . ' ' .
        'WHERE ' . $this->_primaryKey .' IN (' . implode(',', $listIds) . ')';
       
        $results = $this->query($sqlString, array());

        $data    = array();

        foreach ($results as $key => $v) {
            $costItem = clone $this->_entity->init($v);
            $data[$costItem->getId()] = $costItem;
        }
        return $data;
    }
     public function getStatistics($filters = array())
    {

        $sql = 'SELECT * FROM '. $this->_tableName;

        $condition = array();
        if(!empty($filters['type']))  {
            $condition[] = $this->_fieldPrefix."type =".$this->doQuote($filters['type']);
        }
        
         if(!empty($filters['store']))  {
            $condition[] =$this ->_fieldPrefix ."stores_id =".$this->doQuote($filters['store']);
        }

        if(!empty($filters['from']))  {
            $condition[] =$this->_fieldPrefix."created_at >=".$this->doQuote($filters['from']);
        }

        if(!empty($filters['to'])) {
            $condition[] = $this->_fieldPrefix."created_at<=".$this->doQuote($filters['to']);
        }
        $sql .= " WHERE ".VSString::implode(" AND ",$condition);
        $data = $this->query($sql);

        $costs=$this->parseEntities($data);
        return $costs;
    }

    public function getCostByStore($filters = array()){
        $sqlQuery = "SELECT costs_id,costs_stores_id, SUM(costs_value) AS costs_value  FROM " . $this->_tableName;

        $condition = array();

        if(!empty($filters['store'])){
            $condition[] = $this->_fieldPrefix . "stores_id IN (" . VSString::implode(",", $filters['store']) . ")"; 
        }

        if(!empty($filters['from'])){
            $condition[] = "costs_created_at >='". $filters['from'] . "'";
        }

        if(!empty($filters['to'])){
            $condition[] = "costs_created_at <='" . $filters['to']. "'";
        }

        $groupBy = "Group By costs_stores_id";
        $sqlQuery .= " WHERE " . VSString::implode(" AND ", $condition) . ' ' . $groupBy;
        
        $data = $this->Query($sqlQuery);

        $costStore =array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $costStore[$item->getStoresId()]=$item;
        }

        return $costStore;
    }   
}
