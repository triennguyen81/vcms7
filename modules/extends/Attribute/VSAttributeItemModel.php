<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeItemModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_items';
    protected $_primaryKey  = 'attribute_items_id';
    protected $_fieldPrefix = 'attribute_items_';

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

    public function getByAttributeId($attributeId)
    {
        $list = $this->get(array(), array(
            $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
        ));
        $data = array();

        foreach ($list as $v) {
            $item                                 = clone $this->_entity->init($v);
            $this->_items[$v[$this->_primaryKey]] = $item;
            $data[$v[$this->_primaryKey]]         = $item;
        }

        return $data;
    }

    public function addData($list = array(), $attributeId)
    {
        // Beginning transaction
        $this->start();
        // Delete old attribute items
        $deleteSql = 'DELETE FROM ' . $this->_tableName . ' WHERE ' .
        $this->_fieldPrefix . 'attribute_id =?';
        $result = $this->query($deleteSql, array($attributeId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add multi attribute items: delete old attribute items. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($list)) {
            $data = array(
                $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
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
                VSDebug::logError('Add multi attribute items: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

}
