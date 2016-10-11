<?php
/**
 * Class VSAttributePublicModel
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once 'VSAttributeTrait.php';
require_once 'VSAttribute.php';
require_once 'VSAttributeType.php';

class VSAttributePublicModel extends VSModelPublic
{
    use VSAttributeTrait;

    protected $_tableName   = TABLE_PREFIX . 'attributes';
    protected $_primaryKey  = 'attributes_id';
    protected $_fieldPrefix = 'attributes_';
    private $__objects = array();

    /**
     * List of attributes value to filter.
     * @var array
     */
    private $__filters = array();
    /**
     * Soft caching loaded attributes.
     * @var array
     */
    private $__attributes = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->_modelItem = VSModel::getInstance()->load($this, 'Item');
    }

    public function filters($filters = array())
    {
        if (!is_array($filters)) {
            throw new VSException(__METHOD__ . " - Filter argument must be array type");
        }

        $this->__filters = $filters;
    }

    /**
     * Get attributes by object type.
     * @param  mixed $object - String of object name or an instance of object.
     * @return array - List of VSAttributeEntity.
     */
    public function getByObjectType($object = null) {
        if(empty($object)) return array();

        $moduleName = VSModule::parseModuleName($object);
        if(isset($this->__objects[$moduleName])) return $this->__object[$moduleName];

        $sql = "SELECT a.* FROM ".$this->_tableName." a ".
            "WHERE ".$this->_primaryKey." IN (".
                "SELECT DISTINCT(".$this->_objectPrefix."attribute_id) FROM ".$this->_tableObject.
                " WHERE ".$this->_objectPrefix."object_type=?)";
        $data = $this->query($sql,array($moduleName));

        $attributes = array();
        foreach($data as $row) {
            $attribute = clone $this->_entity->init($row);
            $attributes[$attribute->getId()] = $attribute;
        }

        $this->_items += $attributes;
        $this->__objects[$moduleName] = $attributes;

        return $attributes;
    }

    /**
     * Load attributes and theirs value for list of objects.
     * @param  array  $objects - List of VSEntity objects.
     * @return array          - VSEntity objects with loaded attributes and their values.
     */
    public function loadForObjects($objects = array())
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseModuleName(current($objects));
        $objectIds  = VSArray::keys($objects);

        // If attributes of object type not loaded. Load it.
        $attributes = $this->getByObjectType($moduleName);

        $sql = "SELECT * FROM ".$this->_tableObject." ".
            "WHERE ".$this->_objectPrefix."object_type=? ".
            "AND ".$this->_objectPrefix."object_id IN (".implode(",", $objectIds).")";

        $data = $this->query($sql,array($moduleName));

        $attributeItemIds = array();
        foreach ($data as $row) {
            $attribute = $attributes[$row[$this->_objectPrefix.'attribute_id']];
            $objectAttribute = new VSAttribute();
            $objectAttribute->setEntity($attribute);

            $object = $objects[$row[$this->_objectPrefix.'object_id']];
            $object->addAttribute($objectAttribute);

            if(in_array($attribute->getType(),VSAttributeType::HAS_ITEM)) {
                $attributeItemIds[] = $row[$this->_objectPrefix.'value'];
            }

            $objectAttribute->setValue($row[$this->_objectPrefix.'value']);
        }

        if(!empty($attributeItemIds)) {
            $this->_modelItem->loadByIds($attributeItemIds,$attributes);
        }
    }

    /**
     * Get list ids with specified object type.
     * @param  mixed $object - Instance of object or string of object type.
     * @return array         - List of ids.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getObjectIds($object = '')
    {
        if (empty($object)) {
            throw new VSException(__METHOD__ . " - Object is empty");
        }

        // Get attributes by keys
        $attributes = $this->getByKeys(array_keys($this->__filters));
        if (empty($attributes)) {
            return;
        }

        $moduleName = VSModule::parseModuleName($object);
        $sql        = "SELECT tblSet." . $this->_valueObjectFieldPrefix . "object_id AS id FROM (" .
        "SELECT * FROM " . $this->_tableValueObject .
        " WHERE " . $this->_valueObjectFieldPrefix . "attribute_id IN(" . implode(",", array_keys($attributes)) . ")" .
        " AND " . $this->_valueObjectFieldPrefix . "object_type=" . $this->doQuote($moduleName) .
        ") AS tblSet WHERE " . $this->_valueObjectFieldPrefix . "value IN(" . VSString::implode(",", $this->__filters, "'%s'") . ")";
        $data = $this->query($sql);

        $ids = array();
        foreach ($data as $row) {
            $ids[] = $row['id'];
            // $attributeId = $row[$this->_valueObjectFieldPrefix.'attribute_id'];
            // $key = $attributes[$attributeId]->getKey();
            //
            // $ids[] = $id;
            // $this->__attributes[$moduleName][$id][$key] = $row[$this->_valueObjectFieldPrefix.'value'];
        }

        return $ids;
    }

    /**
     * get attribute by group attribute id
     * @param  integer $groupId group attribute id
     * @return array             return array object attribute entity, empty array if group attribute id empty
     */
    public function getByGroupId($groupId = 0)
    {
        if (empty($groupId)) {
            VSDebug::logError('Get attributes by group id error: group id is empty');
            return array();
        }

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_tableGroupData . ' ON ' . $this->_tableName . '.' . $this->_primaryKey . "=" . $this->_tableGroupData . '.' . $this->_groupDataFieldPrefix . 'attribute_id ' .
        'WHERE ' . $this->_groupDataFieldPrefix . 'group_id = ' . intval($groupId) . ' ' .
        'AND `' . $this->_tableName . '`.`' . $this->_fieldPrefix . 'status`=1';

        $list = $this->query($joinSql);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        return $data;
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

        $moduleName = VSModule::parseModuleName($object);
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
     * get values of object link to attribute by object and object id
     * @param  string|object  $object   string name of object or instance of object
     * @param  integer        $objectId object id
     * @return array                    return array of list values with keys are attribute id
     */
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

    public function getByKeys($keys = array())
    {
        if (empty($keys) || !is_array($keys)) {
            throw new VSException(__METHOD__ . " - Keys are empty or not an array");
        }

        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "key IN (" . VSString::implode(",", $keys, "'%s'") . ")" .
        " AND " . $this->_fieldPrefix . "status=1";
        $result = $this->query($sql);

        $attributes = array();
        foreach ($result as $data) {
            $attribute                       = clone $this->_entity->init($data);
            $attributes[$attribute->getId()] = $attribute;
        }

        $this->_items += $attributes;

        return $attributes;
    }

    /**
     * Get attribute by key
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
                $this->_fieldPrefix . 'key'    => $key,
                $this->_fieldPrefix . 'status' => 1,
            )
        );

        if ($result) {
            return clone $this->_entity->init($result);
        }

        return false;
    }
}
