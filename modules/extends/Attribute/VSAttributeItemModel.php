<?php
/**
 * Class VSAttributeItemModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

    public function getByTitle(VSAttributeEntity $attribute, $title = '') {
        if(empty($name)) return null;

        $data = $this->first([], [
            $this->_fieldPrefix.'title' => $title
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    public function getByValue(VSAttributeEntity $attribute, $value = '') {
        if(empty($value)) return null;

        $data = $this->first([], [
            $this->_fieldPrefix.'value' => $value
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    /**
     * Load item by list of id to a list of attributes.
     * @param  array  $ids - List of id.
     * @param array $attributes - List of VSAttributeEntity.
     * @return array - List of VSAttributeItemEntity.
     */
    public function loadByIds($ids = [], $attributes = [])
    {
        if (empty($ids)) {
            return [];
        }

        $ids = VSArray::unique($ids);
        $sql = 'SELECT * FROM ' . $this->_tableName .' 
            WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', VSArray::parseInt($ids)) . ')';

        $data = $this->query($sql);

        $items = [];
        foreach ($data as $row) {
            $item                  = $this->parseEntity($row);
            $items[$item->getId()] = $item;

            if (isset($attributes[$item->getAttributeId()])) {
                $attributes[$item->getAttributeId()]->addItem($item);
            }
        }

        return $items;
    }

    public function getAll()
    {
        $list = $this->get();
        $data = [];

        foreach ($list as $v) {
            $item                         = $this->parseEntity($v);
            $data[$item->getId()]         = $item;
        }

        return $data;
    }

    /**
     * Load item for list of attributes.
     * @param  array  $attributes - List of attributes.
     * @return boolean
     */
    public function loadByAttributes($attributes = [])
    {
        if (empty($attributes)) {
            return false;
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'attribute_id IN(' . VSString::implode(',', VSArray::keys($attributes)) . ')
            ORDER BY ' . $this->_fieldPrefix . 'order DESC';

        $data = $this->query($sql);
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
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
            return [];
        }

        $data = $this->get([], array(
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

        $list = $this->query($joinSql, [$moduleName, $objectId]);
        $data = [];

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

        $list = $this->query($joinSql, [$moduleName, $objectId]);
        $data = [];

        foreach ($list as $k => $v) {
            $data[$v[$this->_objectFieldPrefix . 'item_id']] = $v[$this->_objectFieldPrefix . 'value'];
        }

        return $data;
    }

    public function getObjectIdByIds($object = '', $items = [])
    {
        if (empty($object) || empty($items)) {
            return [];
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $arrBind    = [];
        foreach ($items as $v) {
            $arrBind[] = '?';
        }
        array_unshift($items, $moduleName);

        $sql = 'SELECT `' . $this->_objectFieldPrefix . 'object_id` ' .
        'FROM `' . $this->_objectTableName . '` ' .
        'WHERE ' . $this->_objectFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectFieldPrefix . 'item_id IN (' . implode(',', VSArray::parseInt( $arrBind)) . ')';

        $list = $this->query($sql, $items);
        $data = [];

        foreach ($list as $k => $v) {
            $data[] = $v[$this->_objectFieldPrefix . 'object_id'];
        }

        return $data;
    }

    /**
     * Add one attribute item to an attribute
     * @param array $data [description]
     */
    public function add($data = [])
    {
        return parent::add($data);
    }

    /**
     * Add attribute items (values' options) to an attribute.
     * @param  integer $attributeId - Attribute id.
     * @param  array   $data        - Attribute item data.
     */
    public function addToAttribute($attributeId = 0, $data = [])
    {
        if (empty($attributeId)) {
            throw new VSException(__METHOD__ . ' - Attribute id is empty. It must be specified to add items');
        }

        if(empty($data)) return;

        $dataItem = [
            $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
        ];

        $arrValues = $arrBind = [];
        $count = 0;
        foreach ($data as $key => $dataInput) {
            if(empty($dataInput['title'])) continue;

            $dataItem[$this->_fieldPrefix . 'title'] = VSString::trim($dataInput['title']);
            $dataItem[$this->_fieldPrefix . 'value'] = $dataInput['value'];
            $dataItem[$this->_fieldPrefix . 'order'] = $dataInput['order'] ? $dataInput['order'] : $count;

            $arrValues = array_merge(array_values($dataItem), $arrValues);
            $arrBind[] = '(?,?,?,?)';

            $count++;
        }

        $insertSql = 'INSERT INTO ' . $this->_tableName . '
            (' . VSDatabase::getColumnString('', array_keys($dataItem)) . ')' .'
            VALUES ' . implode(',', $arrBind);
        
        $result = $this->query($insertSql, $arrValues);

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Insert attribute options error');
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
    public function updateData($ids = [], $titles = [], $values = [], $orders = [])
    {
        if (empty($ids) || empty($titles)) {
            return;
        }

        foreach ($ids as $k => $id) {
            $data = [];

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
                    [$this->_primaryKey => $id]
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
    public function addDataObject($object = '', $objectId = 0, $listItems = [], $listItemValues = [])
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

        $result = $this->query($deleteSql, [$moduleName, $objectId]);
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
            $arrValues = $arrBind = [];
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
