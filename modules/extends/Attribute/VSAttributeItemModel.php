<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeItemModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_items';
    protected $_primaryKey  = 'attribute_itemsid';
    protected $_fieldPrefix = 'attribute_items';

    protected $_tableDataName   = TABLE_PREFIX . 'attributes_items_objects';
    protected $_fieldDataPrefix = 'attributes_items_objects_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeItemEntity');
    }

    public function getAll()
    {
        $list = $this->get();
        $data = array();

        foreach ($list as $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function getByIdAttribute($id)
    {
        $sqlString = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "attribue_id =" . $id .
        " ORDER BY " . $this->_primaryKey . " DESC";
        $data  = $this->query($sqlString);
        $items = array();
        foreach ($data as $k => $v) {
            $attributeItem                  = clone $this->_entity->init($v);
            $items[$attributeItem->getId()] = $attributeItem;
        }
        return $items;
    }

    public function addData($list = array(), $id)
    {

        // Beginning transaction
        $this->start();
        // First deleting current relationship
        $deleteSql = 'DELETE FROM ' . $this->_tableName . ' WHERE ' .
        $this->_fieldPrefix . 'attribue_id =?';
        $result = $this->query($deleteSql, array($id));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($list)) {
            $data = array(
                $this->_fieldPrefix . 'attribue_id' => $id,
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
