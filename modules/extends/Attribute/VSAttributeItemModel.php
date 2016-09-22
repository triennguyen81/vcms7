<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeItemModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_items';
    protected $_primaryKey  = 'attribute_items_id';
    protected $_fieldPrefix = 'attribute_items_';

    protected $_objectTableName   = TABLE_PREFIX . 'attributes_items_objects';
    protected $_objectFieldPrefix = 'attributes_items_objects_';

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

    /**
     * get list item by attribute id
     * @param  integer $attributeId attribute id
     * @return array                return array of item entity
     */
    public function getByAttributeId($attributeId = 0)
    {
        if (empty($attributeId)) {
            return array();
        }

        $list = $this->get(
            array(),
            array(
                $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
            ),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC'
        );
        $data = array();

        foreach ($list as $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function getIdsByObject($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            VSDebug::logError('Get attribute item ids by object error: object or objectId is empty.');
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

        $joinSql = 'SELECT ' . $this->_objectFieldPrefix . 'item_id FROM `' . $this->_objectTableName . '` ' .
        'WHERE ' . $this->_objectFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectFieldPrefix . 'object_id = ? ';

        $list = $this->query($joinSql, array($moduleName, $objectId));
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_objectFieldPrefix . 'item_id'];
        }

        return $data;
    }

    public function getValuesByObject($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            VSDebug::logError('Get attribute item values by object error: object or objectId is empty.');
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

        $joinSql = 'SELECT ' . $this->_objectFieldPrefix . 'item_id,' . $this->_objectFieldPrefix . 'value FROM `' . $this->_objectTableName . '` ' .
        'WHERE ' . $this->_objectFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectFieldPrefix . 'object_id = ? ';

        $list = $this->query($joinSql, array($moduleName, $objectId));
        $data = array();

        foreach ($list as $k => $v) {
            $data[$v[$this->_objectFieldPrefix . 'item_id']] = $v[$this->_objectFieldPrefix . 'value'];
        }

        return $data;
    }

    public function getObjectIdByIds($object = '', $items = array())
    {
        if (empty($object) || empty($items)) {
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
        foreach ($items as $v) {
            $arrBind[] = '?';
        }
        array_unshift($items, $moduleName);

        $sql = 'SELECT `' . $this->_objectFieldPrefix . 'object_id` ' .
        'FROM `' . $this->_objectTableName . '` ' .
        'WHERE ' . $this->_objectFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectFieldPrefix . 'item_id IN (' . implode(',', $arrBind) . ')';

        $list = $this->query($sql, $items);
        $data = array();

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_objectFieldPrefix . 'object_id'];
        }

        return $data;
    }

    public function addData($list = array(), $values = array(), $orders = array(), $attributeId = 0)
    {
        if (empty($list) || empty($attributeId)) {
            return;
        }

        // Beginning transaction
        $this->start();

        $data = array(
            $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
            $this->_fieldPrefix . 'value'        => '',
            $this->_fieldPrefix . 'order'        => 0,
        );

        $arrValues = $arrBind = array();
        foreach ($list as $k => $v) {
            if (!empty($v)) {
                $data[$this->_fieldPrefix . 'title'] = $v;

                if (isset($values[$k]) && !empty($values[$k])) {
                    $data[$this->_fieldPrefix . 'value'] = $values[$k];
                }

                if (isset($orders[$k]) && !empty($orders[$k])) {
                    $data[$this->_fieldPrefix . 'order'] = $orders[$k];
                }

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?,?)';
            }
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

        $this->end();

        return true;
    }

    /**
     * update items data
     * @param  array  $ids    list id of items
     * @param  array  $titles list title of items need update
     * @param  array  $orders list order of items need update
     * @return void
     */
    public function updateData($ids = array(), $titles = array(), $values = array(), $orders = array())
    {
        if (empty($ids) || empty($titles)) {
            return;
        }

        foreach ($ids as $k => $id) {
            $data = array();

            if (isset($titles[$k])) {
                $data[$this->_fieldPrefix . 'title'] = $titles[$k];
            }

            if (isset($values[$k])) {
                $data[$this->_fieldPrefix . 'value'] = $values[$k];
            }

            if (isset($orders[$k])) {
                $data[$this->_fieldPrefix . 'order'] = $orders[$k];
            }

            if (!empty($data)) {
                $this->update(
                    $data,
                    array($this->_primaryKey => $id)
                );
            }
        }
    }

    /**
     * add data object link to attribute items
     * @param string|object  $object         object link to attribute items
     * @param integer $objectId       object id
     * @param array   $listItems      array of attribute items id
     * @param array   $listItemValues array of atrribute item values
     * @return boolean|string return true if add success, otherwise empty string
     */
    public function addDataObject($object = '', $objectId = 0, $listItems = array(), $listItemValues = array())
    {
        if (empty($object) || empty($objectId)) {
            VSDebug::logError('Add attribute items object error: object or objectId is empty.');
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
        $deleteSql = 'DELETE FROM `' . $this->_objectTableName . '` WHERE ' .
        $this->_objectFieldPrefix . 'object_type = ? AND ' . $this->_objectFieldPrefix . 'object_id= ?';

        $result = $this->query($deleteSql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add attribute items object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($listItems)) {
            // Start building mass insert query
            $data = array(
                $this->_objectFieldPrefix . 'object_type' => $moduleName,
                $this->_objectFieldPrefix . 'object_id'   => $objectId,
            );
            $arrValues = $arrBind = array();
            foreach ($listItems as $itemId) {
                $data[$this->_objectFieldPrefix . 'item_id'] = intval($itemId);
                $data[$this->_objectFieldPrefix . 'value']   = isset($listItemValues[$itemId]) ? $listItemValues[$itemId] : '';

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->_objectTableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listProductIds, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add attribute items object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

    public function updateTitle($itemId, $title)
    {
        try {
            $this->updateField($itemId, $this->_fieldPrefix . 'title', $title);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return false;
        }

        return true;
    }

    public function updateValue($itemId, $value)
    {
        try {
            $this->updateField($itemId, $this->_fieldPrefix . 'value', $value);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return false;
        }

        return true;
    }
}
