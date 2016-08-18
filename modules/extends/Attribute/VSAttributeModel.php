<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attributes';
    protected $_primaryKey  = 'attributes_id';
    protected $_fieldPrefix = 'attributes_';

    protected $_tableGroupData       = TABLE_PREFIX . 'attributes_groups_data';
    protected $_groupDataFieldPrefix = 'attributes_groups_data_';

    protected $_tableItem       = TABLE_PREFIX . 'attribute_items';
    protected $_itemPrimaryKey  = 'attribute_items_id';
    protected $_itemFieldPrefix = 'attribute_items_';

    protected $_tableValueObject       = TABLE_PREFIX . 'attributes_values_objects';
    protected $_valueObjectFieldPrefix = 'attributes_values_objects_';

    protected $_tableItemObject       = TABLE_PREFIX . 'attributes_items_objects';
    protected $_itemObjectFieldPrefix = 'attributes_items_objects_';

    protected $_tableGroupObject       = TABLE_PREFIX . 'attributes_groups_objects';
    protected $_groupObjectFieldPrefix = 'attributes_groups_objects_';

    const TYPE_TEXT     = 1;
    const TYPE_TEXTAREA = 2;
    const TYPE_WYSIWYG  = 3;
    const TYPE_LIST     = 4;
    const TYPE_RADIO    = 5;
    const TYPE_CHECKBOX = 6;
    const TYPE_COLOR    = 7;
    const TYPE_IMAGE    = 8;
    const TYPE_DOC      = 9;
    const TYPE_VIDEO    = 10;

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->_modelItem = VSModel::getInstance()->load($this, "VSAttributeItemModel");
    }

    public function getListTypes()
    {
        return array(
            self::TYPE_TEXT     => 'text',
            self::TYPE_TEXTAREA => 'textarea',
            self::TYPE_WYSIWYG  => 'wysiwyg',
            self::TYPE_LIST     => 'list',
            self::TYPE_RADIO    => 'radio',
            self::TYPE_CHECKBOX => 'checkbox',
            self::TYPE_COLOR    => 'color',
            self::TYPE_IMAGE    => 'image',
            self::TYPE_DOC      => 'doc',
            self::TYPE_VIDEO    => 'video',
        );
    }

    public function getAll($getDisable = true)
    {
        $elements             = array();
        $arrWhere             = array();
        $elements['order']    = $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        $elements['pagesize'] = VSSetting::s('attribute_admin_default_pagesize', 30);

        if (!$getDisable) {
            $arrWhere[$this->_fieldPrefix . 'status'] = 1;
        }

        $elements['where'] = $arrWhere;
        $list              = $this->getPaging($elements);
        $data              = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        return $data;
    }

    public function searchTitle($keyword)
    {
        return $this->search($keyword, array(), array(
            'order' => $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC',
        ));
    }

    public function getByGroupId($groupId, $getDisable = true)
    {
        if (empty($groupId)) {
            VSDebug::logError('Get attributes by group id error: group id is empty');
            return array();
        }

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_tableGroupData . ' ON ' . $this->_tableName . '.' . $this->_primaryKey . "=" . $this->_tableGroupData . '.' . $this->_groupDataFieldPrefix . 'attribute_id ' .
        'WHERE ' . $this->_groupDataFieldPrefix . "group_id = " . intval($groupId);

        if (!$getDisable) {
            $joinSql .= ' AND `' . $this->_tableName . '`.`' . $this->_fieldPrefix . 'status`=1';
        }

        $list = $this->query($joinSql);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        return $data;
    }

    public function getObjectIdByValues($object = '', $values = array())
    {
        if (empty($object) || empty($values)) {
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $arrBind    = array();
        foreach ($values as $v) {
            $arrBind[] = '?';
        }
        array_unshift($values, $moduleName);

        $sql = 'SELECT `' . $this->_valueObjectFieldPrefix . 'object_id` ' .
        'FROM `' . $this->_tableValueObject . '` ' .
        'WHERE ' . $this->_valueObjectFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_valueObjectFieldPrefix . 'value IN (' . implode(',', $arrBind) . ')';

        $list = $this->query($sql, $values);
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_valueObjectFieldPrefix . 'object_id'];
        }

        return $data;
    }

    public function getValuesByObject($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            VSDebug::logError('Get attribute values by object error: object or objectId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $objectId   = intval($objectId);

        $joinSql = 'SELECT `' . $this->_tableValueObject . '`.* FROM `' . $this->_tableValueObject . '` ' .
        'WHERE ' . $this->_valueObjectFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_valueObjectFieldPrefix . 'object_id = ? ';

        $list = $this->query($joinSql, array($moduleName, $objectId));
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_valueObjectFieldPrefix . 'attribute_id']] = $v[$this->_valueObjectFieldPrefix . 'value'];
        }

        return $data;
    }

    public function addValuesObject($object = '', $objectId = 0, $listValues = array())
    {
        if (empty($object) || empty($objectId)) {
            VSDebug::logError('Add attribute values object error: object or objectId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $objectId   = intval($objectId);

        // Beginning transaction
        $this->start();

        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->_tableValueObject . '` WHERE ' .
        $this->_valueObjectFieldPrefix . 'object_type = ? AND ' . $this->_valueObjectFieldPrefix . 'object_id= ?';

        $result = $this->query($deleteSql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add attribute values object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($listValues)) {
            // Start building mass insert query
            $data = array(
                $this->_valueObjectFieldPrefix . 'object_type' => $moduleName,
                $this->_valueObjectFieldPrefix . 'object_id'   => $objectId,
            );
            $arrValues = $arrBind = array();
            foreach ($listValues as $attributeId => $value) {
                $data[$this->_valueObjectFieldPrefix . 'attribute_id'] = intval($attributeId);
                $data[$this->_valueObjectFieldPrefix . 'value']        = $value;

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->_tableValueObject . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listProductIds, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add attribute values object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

}
