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
}
