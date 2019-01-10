<?php
/**
 * Class VSAttributeModel
 * @category Module
 * @package Attribute
 * @author Nguyen Nguyen Dinh <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Trait' . DS . 'VSModel' . PHP_EXT;
require_once __DIR__ . DS . 'VSAttributeType' . PHP_EXT;
require_once 'VSAttribute.php';

class VSAttributeModel extends VSModelBackend
{
    use VSAttributeModelTrait;

    protected $_tableName   = TABLE_PREFIX . 'attributes';
    protected $_primaryKey  = 'attributes_id';
    protected $_fieldPrefix = 'attributes_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->_modelItem = VSModel::load($this, 'VSAttributeItemModel');
    }

    /**
     * Get attributes by object type.
     * @param  mixed $object - String of object name or an instance of object.
     * @return array - List of VSAttributeEntity.
     */
    public function getByObjectType($object = null)
    {
        if (empty($object)) {
            return array();
        }

        $moduleName = VSModule::parseName($object);
        if (isset($this->__objects[$moduleName])) {
            return $this->__objects[$moduleName];
        }

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
        'WHERE ' . $this->_primaryKey . ' IN (' .
        'SELECT DISTINCT(' . $this->_objectPrefix . 'attribute_id) FROM ' . $this->_tableObject .
        ' WHERE ' . $this->_objectPrefix . 'object_type=?)';
        $data = $this->query($sql, array($moduleName));

        $attributes = $this->parseEntities($data);

        $this->_items += $attributes;
        $this->__objects[$moduleName] = $attributes;

        return $attributes;
    }

    /**
     * Load attributes and theirs value for list of objects.
     * @param  array  $objects - List of VSEntity objects.
     * @return array          - VSEntity objects with loaded attributes and their values.
     */
    public function loadByObjects($objects = array())
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(current($objects));
        $objectIds  = VSArray::keys($objects);

        // If attributes of object type not loaded. Load it.
        $attributes = $this->getByObjectType($moduleName);

        $sql = 'SELECT * FROM ' . $this->_tableObject . ' ' .
        'WHERE ' . $this->_objectPrefix . 'object_type=? ' .
        'AND ' . $this->_objectPrefix . 'object_id IN (' . implode(',', $objectIds) . ')';

        $data = $this->query($sql, array($moduleName));

        $attributeItemIds = array();
        foreach ($data as $row) {
            $attribute       = $attributes[$row[$this->_objectPrefix . 'attribute_id']];
            $objectAttribute = new VSAttribute();
            $objectAttribute->setEntity($attribute);

            $object = $objects[$row[$this->_objectPrefix . 'object_id']];
            $object->addAttribute($objectAttribute);

            // If attribute type is having item type, save item ids
            if (in_array($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                $attributeItemIds[] = $row[$this->_objectPrefix . 'value'];
            }

            $objectAttribute->setValue($row[$this->_objectPrefix . 'value']);
        }
        // Load attribute items
        if (!empty($attributeItemIds)) {
            $this->_modelItem->loadByIds($attributeItemIds, $attributes);
        }
    }

    /**
     * Remove all object has value contain attribute item
     * @param  integer $attributeId attribute id contain item
     * @param  integer $itemId      Id of item
     */
    public function removeObjectByItem($attributeId = 0, $itemId = 0)
    {
        $sql = 'DELETE FROM ' . $this->_tableObject .
        ' WHERE ' . $this->_objectPrefix . 'attribute_id=?' .
        ' AND ' . $this->_objectPrefix . 'value=?';

        $result = $this->query($sql, array(intval($attributeId), intval($itemId)));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error occur while deleting attribute objects');
        }
    }

    /**
     * Remove all data related to object. Using with remove function of object.
     * @param  string  $object   - Object instance or name to identify module name.
     * @param  integer $objectId - Id of object.
     */
    public function removeObject($object = '', $objectId = 0)
    {
        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        // Delete attributes' values
        $sql = 'DELETE FROM ' . $this->_tableObject .
        ' WHERE ' . $this->_objectPrefix . 'object_type=?' .
        ' AND ' . $this->_objectPrefix . 'object_id=?';

        $result = $this->query($sql, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - An error occur while deleting attribute values');
        }
    }

    /**
     * Remove an attribute from group.
     * @param  integer $id
     * @param  integer $groupId
     * @return boolean
     */
    public function removeGroup($id = 0, $groupId = 0)
    {
        $sql = 'DELETE FROM ' . $this->_tableAttributeGroup . ' ' .
        'WHERE ' . $this->_attributeGroupPrefix . 'attribute_id = ? ' .
        'AND ' . $this->_attributeGroupPrefix . 'group_id = ?';

        $result = $this->query($sql, array($id, $groupId));

        if ($result === false) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá attribute khỏi group',
                'attribute_remove_group_err'
            );
        }

        return true;
    }

    /**
     * Edit an attribute. Override method of parent.
     * @param  integer $id   - Attribute id.
     * @param  array   $data - Attribute data.
     */
    public function edit($id = 0, $data = array())
    {
        parent::edit($id, $data);

        $this->_modelItem->add($id, $data);
    }

    /**
     * Add an attribute.
     * @param  array $data - Attribute data.
     */
    public function add($data = array())
    {
        $attributeId = parent::add($data);

        $this->addGroups($attributeId, $data['groups']);
        // Add option to attribute
        $this->_modelItem->add($attributeId, $data);

        $this->end();
    }

    /**
     * Add an attribute to groups.
     * @param  integer $attributeId - Attribute id.
     * @param  array   $groupIds    - List of group id.
     */
    public function addGroups($attributeId = 0, $groupIds = array())
    {
        if (empty($attributeId) || empty($groupIds)) {
            return;
        }

        $data = array(
            'attribute_id' => intval($attributeId),
        );

        $arrValues = $arrBind = array();
        foreach ($groupIds as $id) {
            $data['group_id'] = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO ' . $this->_tableAttributeGroup .
        ' (' . VSDatabase::getColumnString($this->_attributeGroupPrefix, array_keys($data)) . ') ' .
        'VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Error while adding attribute to groups');
        }

        return true;
    }

    public function getAll($filters = array())
    {
        if (isset($filters['unlimit']) && $filters['unlimit'] === true) {
            $data = $this->get(array(), array(), 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC');
        } else {
            $elements             = array();
            $elements['order']    = $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
            $elements['pagesize'] = VSSetting::s('attribute_admin_default_pagesize', 30);
            $data                 = $this->getPagingData($elements);
        }

        $attributes = $this->parseEntities($data);

        return $attributes;
    }

    public function searchTitle($keyword)
    {
        return $this->search($keyword, array(), array(
            'order' => $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC',
        ));
    }

    /**
     * get attribute by key
     * @param  string $key attribute key
     * @return boolean|object return object attribute entity if key exist, otherwise false
     */
    public function getByKey($key = '')
    {
        if (empty($key)) {
            return false;
        }

        $result = $this->first(array(),
            array(
                $this->_fieldPrefix . 'key' => $key,
            )
        );

        if ($result) {
            return clone $this->_entity->init($result);
        }

        return false;
    }

    /**
     * Get attribute by group attribute id
     * @param  integer $groupId group attribute id
     * @return array             return array object attribute entity, empty array if group attribute id empty
     */
    public function getByGroupId($groupId = 0, $filters = array())
    {
        if (empty($groupId)) {
            VSDebug::logError('Get attributes by group id error: group id is empty');
            return array();
        }

        $sql = 'SELECT a.* FROM `' . $this->_tableName . '` a ' .
        'LEFT JOIN ' . $this->_tableAttributeGroup . ' ag ON a.' . $this->_primaryKey . '=ag.' . $this->_attributeGroupPrefix . 'attribute_id ';

        $condition   = array();
        $condition[] = 'ag.' . $this->_attributeGroupPrefix . 'group_id = ' . intval($groupId);
        if (!empty($filters['types'])) {
            $condition[] = 'a.' . $this->_fieldPrefix . 'type IN (' . VSString::implode(',', $filters['types']) . ')';
        }

        $sql .= 'WHERE ' . VSString::implode(' AND ', $condition) . '
            ORDER BY ' . $this->_fieldPrefix . 'order DESC';

        $data = $this->query($sql);

        $attributes = $this->parseEntities($data);

        if (!isset($filters['load_item']) || $filters['load_item'] !== false) {
            $this->_modelItem->loadByAttributes($attributes);
        }

        return $attributes;
    }

    /**
     * Get object id link to attribute by values
     * @param  string|object $object string name of object or instance of object
     * @param  array         $values array of values
     * @return array                 array of list object id
     */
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

    /**
     * Edit object's attribute value.
     * @param  integer $id         - Attribute id.
     * @param  mixed  $objectType - String of object name or instance of object.
     * @param  integer $objectId   - Object id.
     * @param  mixed   $values      - String value or array of itemIds.
     * @return boolean
     */
    public function editValue($id = 0, $object = null, $objectId = 0, $values)
    {
        if (empty($id) || empty($object)) {
            throw new VSException(__METHOD__ . ' - Attribute id or object type is empty');
        }

        $attribute = $this->getItem($id);

        if (empty($objectId) && $object instanceof VSEntity) {
            $objectId = $object->getId();
        }

        if (empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        // if attribute type is having item type
        if (VSArray::has($attribute->getType(), VSAttributeType::HAS_ITEM)) {
            $sql = 'DELETE FROM ' . $this->_tableObject . ' ' .
            'WHERE ' . $this->_objectPrefix . 'object_type=? ' .
            'AND ' . $this->_objectPrefix . 'object_id=? ' .
            'AND ' . $this->_objectPrefix . 'attribute_id=?';

            $result = $this->query($sql, array($moduleName, $objectId, $attribute->getId()));
            if ($result === false) {
                throw new VSException(__METHOD__ . ' - An error occur while deleting attribute object value');
            }

            // if value empty then delete attribute object value
            if (empty($values) && !VSArray::valid($values)) {
                return true;
            }

            foreach ($values as $k => $itemId) {
                try {
                    $item = $this->_modelItem->getItem($itemId);
                } catch (VSException $e) {
                    $newItemId = $this->_modelItem->addOne(array(
                        'attribute_id' => $attribute->getId(),
                        'title'        => $itemId,
                    ));

                    $values[$k] = $newItemId;
                }
            }

            $this->addObjectValues($moduleName, $objectId, [$attribute->getId() => $values]);
        } else {
            $count = $this->count(
                $this->_objectPrefix . 'object_type=' . $this->doQuote($moduleName) .
                ' AND ' . $this->_objectPrefix . 'object_id=' . intval($objectId) .
                ' AND ' . $this->_objectPrefix . 'attribute_id=' . $attribute->getId()
                , $this->_tableObject);

            if ($count < 1) {
                $data = [
                    $this->_objectPrefix . 'object_type'  => $moduleName,
                    $this->_objectPrefix . 'object_id'    => $objectId,
                    $this->_objectPrefix . 'attribute_id' => $id,
                    $this->_objectPrefix . 'value'        => $values,
                ];

                $result = $this->insert($data, $this->_tableObject);
            } else {
                $result = $this->update([$this->_objectPrefix . 'value' => $values], [
                    $this->_objectPrefix . 'object_type'  => $moduleName,
                    $this->_objectPrefix . 'object_id'    => $objectId,
                    $this->_objectPrefix . 'attribute_id' => $id,
                ], '', $this->_tableObject);
            }
        }

        return true;
    }

    /**
     * Get attribute values of an object.
     * @param  mixed  $object   - String of object name or instance of object.
     * @param  integer $objectId - Object id, if $object is instance of VSEntity, no need to pass this argument.
     * @return array            - Attribute values.
     */
    public function getObjectValues($object = null, $objectId = 0)
    {
        if (empty($object)) {
            throw new VSException(__METHOD__ . ' - Object is empty');
        }

        if (empty($objectId) && $object instanceof VSEntity) {
            $objectId = $object->getId();
        }

        if (empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        if (empty($moduleName)) {
            $moduleName = ucfirst(VSRequest::vs(0));
        }

        $objectId = intval($objectId);

        $joinSql = 'SELECT * FROM `' . $this->_tableObject . '` ' .
        'WHERE ' . $this->_objectPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectPrefix . 'object_id = ? ';

        $data   = $this->query($joinSql, array($moduleName, $objectId));
        $values = array();

        foreach ($data as $row) {
            if (isset($values[$row[$this->_objectPrefix . 'attribute_id']])) {
                if (!VSArray::valid($values[$row[$this->_objectPrefix . 'attribute_id']])) {
                    $values[$row[$this->_objectPrefix . 'attribute_id']] = [$values[$row[$this->_objectPrefix . 'attribute_id']]];
                }

                $values[$row[$this->_objectPrefix . 'attribute_id']][] = $row[$this->_objectPrefix . 'value'];

            } else {
                $values[$row[$this->_objectPrefix . 'attribute_id']] = $row[$this->_objectPrefix . 'value'];
            }
        }

        return $values;
    }

    /**
     * Add attribute values to an object.
     * @param  string  $object   - Object to identify to link to attribute.
     * @param  integer $objectId - Object id, if $object is an VSEntity, no need to pass this argument.
     * @param  array   $values   - Attribute values.
     */
    public function addObjectValues($object = '', $objectId = 0, $values = array())
    {
        if (empty($values)) {
            return;
        }

        if (empty($object)) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Object is empty');
        }

        if (empty($objectId) && $object instanceof VSEntity) {
            $objectId = $object->getId();
        }

        if (empty($objectId)) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Object id is empty');
        }

        $moduleName = VSModule::parseName($object);
        $objectId   = intval($objectId);

        // Start building mass insert query
        $data = array(
            $this->_objectPrefix . 'object_type' => $moduleName,
            $this->_objectPrefix . 'object_id'   => $objectId,
        );
        $arrValues = $arrBind = array();

        foreach ($values as $attributeId => $value) {
            if ($value === null) {
                continue;
            }

            if (VSArray::valid($value)) {
                foreach ($value as $attrItemId) {
                    $data[$this->_objectPrefix . 'attribute_id'] = intval($attributeId);
                    $data[$this->_objectPrefix . 'value']        = $attrItemId;

                    $arrValues = array_merge(array_values($data), $arrValues);
                    $arrBind[] = '(?,?,?,?)';
                }
            } else {
                $data[$this->_objectPrefix . 'attribute_id'] = intval($attributeId);
                $data[$this->_objectPrefix . 'value']        = $value;

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?,?)';
            }
        }

        $insertSql = 'INSERT INTO `' . $this->_tableObject . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add attribute values error');
        }

        return true;
    }

}
