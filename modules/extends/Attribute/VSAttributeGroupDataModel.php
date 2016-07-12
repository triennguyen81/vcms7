<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeGroupDataModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_group_data';
    protected $_primaryKey  = 'attribute_group_data_id';
    protected $_fieldPrefix = 'attribute_group_data_';

    protected $_groupattributes = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeGroupDataEntity');
    }

    public function getAll()
    {
        $sqlString = "SELECT * FROM " . $this->_tableName;
        $data      = $this->query($sqlString);
        foreach ($data as $k => $v) {
            $attributeItem                              = clone $this->_entity->init($v);
            $this->_groupattributes[$attributeItem->getId()] = $attributeItem;
        }

        return $this->_groupattributes;
    }
    public function getListByIdGroup($id)
    {
        if(!$id)
        {
            return;
        }
        $sqlString = "SELECT * FROM " . $this->_tableName;
        $sqlString .= " WHERE ".$this->_fieldPrefix."id_group = ".$id;
        $data      = $this->query($sqlString);
        foreach ($data as $k => $v) {
            $attributeItem                              = clone $this->_entity->init($v);
            $this->_groupattributes[$attributeItem->getId()] = $attributeItem;
        }
        return $this->_groupattributes;
    }
    public function addData($list=array(),$id)
    {
        
        // Beginning transaction
        $this->start();
        // First deleting current relationship
        $deleteSql = 'DELETE FROM ' . $this->_tableName . ' WHERE ' .
        $this->_fieldPrefix . 'id_group =?';
        $result = $this->query($deleteSql,array($id));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($list)) {
            $data = array(
                $this->_fieldPrefix . 'id_group' => $id,
            );
            $arrValues = $arrBind = array();
            foreach ($list as $value) {
                $data[$this->_fieldPrefix . 'id_attribute'] = $value;

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?)';
            }
            $insertSql = 'INSERT INTO `' . $this->_tableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }
        $this->end();

        return true;
    }
}
