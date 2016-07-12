<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeItemModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_item';
    protected $_primaryKey  = 'attribute_item_id';
    protected $_fieldPrefix = 'attribute_item_';

    protected $_tableDataName   = TABLE_PREFIX . 'attribute_product_item';
    protected $_dataKey  = 'attribute_product_item_id';
    protected $_fieldDataPrefix = 'attribute_product_item_';

    protected $_attributes = array();
    protected $_data       = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeItemEntity');
    }

    public function getAll()
    {
        $attributesData = $this->get(array(), array(), "LIMIT 0,10");
        foreach ($attributesData as $k => $v) {
            $attributeItem                              = clone $this->_entity->init($v);
            $this->_attributes[$attributeItem->getId()] = $attributeItem;
        }

        return $this->_attributes;
    }
    public function getByIdAttribute($id)
    {
        $sqlString = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "id_attribute =" . $id.
        " ORDER BY ".$this->_primaryKey . " DESC";
        $data = $this->query($sqlString);
        $items = array();
        foreach ($data as $k => $v) {
            $attributeItem                        = clone $this->_entity->init($v);
            $items[$attributeItem->getId()] = $attributeItem;
        }
        return $items;
    }
    public function addData($list=array(),$id)
    {
        
        // Beginning transaction
        $this->start();
        // First deleting current relationship
        $deleteSql = 'DELETE FROM ' . $this->_tableName . ' WHERE ' .
        $this->_fieldPrefix . 'id_attribute =?';
        $result = $this->query($deleteSql,array($id));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($list)) {
            $data = array(
                $this->_fieldPrefix . 'id_attribute' => $id,
            );
            $arrValues = $arrBind = array();
            foreach ($list as $value) {
                $data[$this->_fieldPrefix . 'title'] = $value;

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
