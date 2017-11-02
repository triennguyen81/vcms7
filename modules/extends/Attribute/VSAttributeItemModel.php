<?php
/**
 * Class VSAttributeItemModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

    /**
     * Load item by list of id to a list of attributes.
     * @param  array  $ids - List of id.
     * @param array $attributes - List of VSAttributeEntity.
     * @return array - List of VSAttributeItemEntity.
     */
    public function loadByIds($ids = array(), $attributes = array())
    {
        if (empty($ids)) {
            return array();
        }

        $ids = VSArray::unique($ids);
        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_primaryKey . " IN (" . VSString::implode(",", $ids) . ")";

        $data = $this->query($sql);

        $items = array();
        foreach ($data as $row) {
            $item                  = clone $this->_entity->init($row);
            $items[$item->getId()] = $item;

            if (isset($attributes[$item->getAttributeId()])) {
                $attributes[$item->getAttributeId()]->addItem($item);
            }
        }

        $this->_items += $items;

        return $items;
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
     * Load item for list of attributes.
     * @param  array  $attributes - List of attributes.
     * @return boolean
     */
    public function loadForAttributes($attributes = array())
    {
        if (empty($attributes)) {
            return false;
        }

        $sql = "SELECT * FROM " . $this->_tableName . "
            WHERE " . $this->_fieldPrefix . "attribute_id IN(" . VSString::implode(",", VSArray::keys($attributes)) . ")
            ORDER BY " . $this->_fieldPrefix . "order DESC";

        $data = $this->query($sql);
        foreach ($data as $row) {
            $item = clone $this->_entity->init($row);
            $attributes[$item->getAttributeId()]->addItem($item);
        }

        return true;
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

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
        ),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC'
        );

        $items = $this->parseEntities($data);

        return $items;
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

    /**
     * Add one attribute item to an attribute
     * @param array $data [description]
     */
    public function addOne($data = array())
    {
        return parent::add($data);
    }

    /**
     * Add attribute items (values' options) to an attribute.
     * @param  integer $attributeId - Attribute id.
     * @param  array   $data        - Attribute item data.
     */
    public function add($attributeId = 0, $data = array())
    {
        if (empty($attributeId)) {
            throw new VSException(__METHOD__ . " - Attribute id is empty. It must be specified to add items");
        }

        $itemData = array(
            $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
        );

        $count = count($data['item_title']);
        if ($count < 1) {
            return;
        }

        $arrValues = $arrBind = array();
        foreach ($data['item_title'] as $k => $title) {
            if (empty($title)) {
                continue;
            }

            $itemData[$this->_fieldPrefix . 'title'] = VSString::trim($title);
            $itemData[$this->_fieldPrefix . 'value'] = $data['item_value'][$k] ? $data['item_value'][$k] : '';
            $itemData[$this->_fieldPrefix . 'order'] = $data['item_order'][$k] ? $data['item_order'][$k] : $count;

            $arrValues = array_merge(array_values($itemData), $arrValues);
            $arrBind[] = '(?,?,?,?)';

            $count--;
        }

        $insertSql = 'INSERT INTO `' . $this->_tableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($itemData)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        $result = $this->query($insertSql, $arrValues);

        if ($result === false) {
            throw new VSException(__METHOD__ . " - Insert attribute options error");
        }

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
