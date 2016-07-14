<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_groups';
    protected $_primaryKey  = 'attribute_groups_id';
    protected $_fieldPrefix = 'attribute_groups_';

    protected $_tableDataName   = TABLE_PREFIX . 'attribute_groups_data';
    protected $_dataFieldPrefix = 'attribute_groups_data_';

    protected $_tableObjectsName   = TABLE_PREFIX . 'attributes_groups_objects';
    protected $_objectsFieldPrefix = 'attributes_groups_objects_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeGroupEntity');
    }

    public function getAll()
    {
        $list = $this->get();
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function addData($listAttribueIds = array(), $groupId)
    {

        // Beginning transaction
        $this->start();
        // First deleting old attributes of group
        $deleteSql = 'DELETE FROM ' . $this->_tableDataName . ' WHERE ' .
        $this->_fieldPrefix . 'group_id = ' . intval($groupId);
        $result = $this->query($deleteSql);
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add attribute group data: delete old attributes of group. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($listAttribueIds)) {
            $data = array(
                $this->_dataFieldPrefix . 'group_id' => $id,
            );
            $arrValues = $arrBind = array();
            foreach ($listAttribueIds as $value) {
                $data[$this->_dataFieldPrefix . 'id_attribute'] = $value;

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->_tableDataName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add attribute group data: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }
}
