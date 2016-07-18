<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_groups';
    protected $_primaryKey  = 'attribute_groups_id';
    protected $_fieldPrefix = 'attribute_groups_';

    protected $_tableDataName   = TABLE_PREFIX . 'attributes_groups_data';
    protected $_dataFieldPrefix = 'attributes_groups_data_';

    protected $_tableObjectsName   = TABLE_PREFIX . 'attributes_groups_objects';
    protected $_objectsFieldPrefix = 'attributes_groups_objects_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeGroupEntity');
    }

    public function getAll()
    {
        $list = $this->get(array($this->_fieldPrefix), array(),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_primaryKey . ' DESC'
        );
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    /**
     * Get attribute group default
     * @return VSAttributeGroupEntity false if group is empty
     */
    public function getDefault()
    {
        $groupDefault = $this->first(array($this->_primaryKey),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_primaryKey . ' DESC'
        );

        if (isset($groupDefault[$this->_primaryKey])) {
            return $this->getItem($groupDefault[$this->_primaryKey]);
        }

        return false;
    }

    public function addData($listAttributeIds = array(), $groupId)
    {
        if (empty($groupId)) {
            return;
        }

        $groupId = intval($groupId);

        // Beginning transaction
        $this->start();

        $selectSql = 'SELECT COUNT(' . $this->_dataFieldPrefix . 'attribute_id) as c ' .
        'FROM `' . $this->_tableDataName . '` WHERE `' .
        $this->_dataFieldPrefix . 'group_id` = ' . $groupId;

        $result = $this->query($selectSql);

        if ($result[0]['c'] > 0) {
            // First deleting old attributes of group
            $deleteSql = 'DELETE FROM `' . $this->_tableDataName . '` WHERE `' .
            $this->_dataFieldPrefix . 'group_id`=?';
            $result = $this->query($deleteSql, array($groupId));
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add attribute group data: delete old attributes of group. SQL: ' . $deleteSql);
                return;
            }
        }

        if (!empty($listAttributeIds)) {
            $data = array(
                $this->_dataFieldPrefix . 'group_id' => $groupId,
            );
            $arrValues = $arrBind = array();
            foreach ($listAttributeIds as $value) {
                $data[$this->_dataFieldPrefix . 'attribute_id'] = intval($value);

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
