<?php
/**
 * Class VSReporteverydayChangemoneyModel
 */

class VSReporteverydayChangemoney extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'changemoney';
    protected $_primaryKey = 'changemoney_id';
    protected $_changemoney = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll() {
        $changemoneyData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($changemoneyData as $k => $v) {
            $changemoneyItem = clone $this->_entity->init($v);
            $this->_changemoney[$changemoneyItem->getId()] = $changemoneyItem;
        }
        return $this->_changemoney;
    }

    public function delete( $objectId)
    {
        $objectId   = intval($objectId);
        $sql = 'DELETE FROM '. $this->_tableName . ' WHERE ' .$this->_fieldPrefix . 'changemoney_id = "'.$objectId.'"';
        $result = $this->query($sql);
       
        return true;
    }

    public function getChangemenyStore($fillters = array()){
        $sqlQuery = "SELECT changemoney_id, changemoney_store_id, SUM(changemoney_firstday) AS changemoney_firstday, SUM(changemoney_papers) AS changemoney_papers, SUM(changemoney_coins) AS changemoney_coins FROM " . $this->_tableName;

        $condition = array();
        if(!empty($fillters['from'])){
            $condition[] = "changemoney_created_at >='". $fillters['from'] . "'";
        }

        if(!empty($fillters['to'])){
            $condition[] = "changemoney_created_at <='" . $fillters['to']. "'";
        }
        $groupBy = "Group By changemoney_store_id";
        $sqlQuery .= " WHERE " . VSString::implode(" AND ", $condition) .' '. $groupBy;

        $data = $this->Query($sqlQuery);

        $changeStore =array();
        foreach ($data as $row) {
            $item=$this->parseEntity($row);
            $changeStore[$item->getStoreId()]=$item;
        }

        return $changeStore;
    }
}
