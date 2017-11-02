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
    private $__objects      = array();

    private $__keys = array();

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
        $this->_modelItem = VSModel::load($this, 'Item');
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

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "WHERE " . $this->_primaryKey . " IN (" .
        "SELECT DISTINCT(" . $this->_objectPrefix . "attribute_id) FROM " . $this->_tableObject .
        " WHERE " . $this->_objectPrefix . "object_type=?)";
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
    public function loadForObjects($objects = array())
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
                $attributeItemIds[] = intval($row[$this->_objectPrefix . 'value']);
            }

            $value = $row[$this->_objectPrefix.'value'];
            if($attribute->getType() == VSAttributeType::NUMBER) {
                $value = floatval($value);
            }

            $objectAttribute->setValue($value);
        }

        // Load attribute items
        if (!empty($attributeItemIds)) {
            $this->_modelItem->loadByIds($attributeItemIds, $attributes);
        }
    }

    // /**
    //  * Get object ids by group id.
    //  * @param  integer $groupId - Group id.
    //  * @param  integer $value   - Item value.
    //  * @param  integer $limit   - Size for pagination.
    //  * @return array           - List of ids.
    //  */
    // public function getObjectIdsByItemId($itemId = 0, $groupId = 0, $limit = 12) {
    //     if(empty($groupId)) {
    //         throw new VSException(__METHOD__." - Group id is empty");
    //     }
    //
    //     $groupId = intval($groupId);
    //     $sql = "SELECT ao.".$this->_groupObjectPrefix."object_id as id FROM ".$this->_tableGroupObject." go ".
    //         "LEFT JOIN ".$this->_tableObject." ao ON ao.".$this->_objectPrefix."object_id=go.".$this->_groupObjectPrefix."object_id ".
    //         "WHERE go.".$this->_groupObjectPrefix."group_id=".intval($groupId)." ".
    //         "AND ao.".$this->_objectPrefix."value=".$this->doQuote($value);
    //
    //     $data = $this->getPagingByCustomSQL($sql, $limit);
    //
    //     $ids = array();
    //     foreach($data as $row) {
    //         $ids[] = $row['id'];
    //     }
    //
    //     return  $ids;
    // }

    /**
     * Get list of object ids by attribute id.
     * @param  integer $attributeId - Attribute id.
     * @param  mixed  $object      - String object name or instance of object.
     * @param  string  $value       - Value to filter.
     * @return array               - List of object id.
     */
    public function getObjectIdsById($attributeId = 0, $object = null, $value = "", $limit = 12)
    {
        if (empty($attributeId) || empty($object)) {
            return array();
        }

        $limit      = intval($limit);
        $moduleName = VSModule::parseName($object);
        $conditions = array(
            $this->_objectPrefix . 'attribute_id' => $attributeId,
            $this->_objectPrefix . 'object_type'  => $moduleName,
        );

        if (!empty($value)) {
            $conditions[$this->_objectPrefix . 'value'] = $value;
        }

        $data = $this->getPaging(array(
            'columns'  => array($this->_objectPrefix . 'object_id'),
            'where'    => $conditions,
            'order'    => $this->_objectPrefix . "object_id DESC",
            'table'    => $this->_tableObject,
            'pagesize' => $limit,
        ));

        $ids = array();
        foreach ($data as $row) {
            $ids[] = $row[$this->_objectPrefix . 'object_id'];
        }

        return $ids;
    }

    // /**
    //  * Get list ids with specified object type.
    //  * @param  mixed $object - Instance of object or string of object type.
    //  * @return array         - List of ids.
    //  */
    // public function getObjectIdsByItemValue($object = '', $attributeId = "", $itemValue = "", $limit = 12)
    // {
    //     if (empty($object) || empty($attributeId) || empty($itemValue)) {
    //         throw new VSException(__METHOD__ . " - Object, attribute id or item value is empty");
    //     }
    //
    //     $moduleName = VSModule::parseName($object);
    //     $attributeId = intval($attributeId);
    //
    //     $sql = "SELECT ao.".$this->_objectPrefix."object_id as id FROM " . $this->_tableObject ." ao ";
    //     $condition = "";
    //     if($groupIds = $this->__filters['attribute_groups']) {
    //         $sql .= "LEFT JOIN ".$this->_tableGroupObject." gr ".
    //             "ON gr.".$this->_groupObjectPrefix."object_id=ao.".$this->_objectPrefix."object_id ";
    //         $condition = " AND ".$this->_groupObjectPrefix."group_id IN (".VSString::implode(",",$groupIds).")";
    //         unset($this->__filters['attribute_groups']);
    //     }
    //
    //     $sql .= "WHERE ao." . $this->_objectPrefix . "attribute_id=".$attributeId." ".
    //         "AND ao." . $this->_objectPrefix . "object_type=" . $this->doQuote($moduleName)." ".
    //         "AND ao.".$this->_objectPrefix."value=".$this->doQuote($itemValue).$subCondition;
    //
    //     $data = $this->getPagingByCustomSQL($sql,$limit);
    //
    //     $ids = array();
    //     foreach ($data as $row) {
    //         $ids[] = $row['id'];
    //         // $attributeId = $row[$this->_objectPrefix.'attribute_id'];
    //         // $key = $attributes[$attributeId]->getKey();
    //         //
    //         // $ids[] = $id;
    //         // $this->__attributes[$moduleName][$id][$key] = $row[$this->_objectPrefix.'value'];
    //     }
    //
    //     return $ids;
    // }

    // /**
    //  * get attribute by group attribute id
    //  * @param  integer $groupId group attribute id
    //  * @return array             return array object attribute entity, empty array if group attribute id empty
    //  */
    // public function getByGroupId($groupId = 0)
    // {
    //     if (empty($groupId)) {
    //         VSDebug::logError('Get attributes by group id error: group id is empty');
    //         return array();
    //     }
    //
    //     $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
    //     'LEFT JOIN ' . $this->_tableGroupData . ' ON ' . $this->_tableName . '.' . $this->_primaryKey . "=" . $this->_tableGroupData . '.' . $this->_groupDataFieldPrefix . 'attribute_id ' .
    //     'WHERE ' . $this->_groupDataFieldPrefix . 'group_id = ' . intval($groupId) . ' ' .
    //     'AND `' . $this->_tableName . '`.`' . $this->_fieldPrefix . 'status`=1';
    //
    //     $list = $this->query($joinSql);
    //     $data = array();
    //
    //     foreach ($list as $k => $v) {
    //         $item                         = clone $this->_entity->init($v);
    //         $this->_items[$item->getId()] = $item;
    //         $data[$item->getId()]         = $item;
    //     }
    //
    //     return $data;
    // }

    // /**
    //  * Get list of object id by specific values of an attribute.
    //  * @param  mixed  $object - String of object name or instance of object.
    //  * @param  integer $id     - Attribute id.
    //  * @param  array   $values - List of values.
    //  * @return array          - List of id.
    //  */
    // public function getObjectIdsByValue($object = null, $id = 0, $values = array(), $limit = 12)
    // {
    //     if (empty($object) || empty($id) || empty($values)) {
    //         throw new VSException(
    //             "Không xác định được loại đối tượng và id thuộc tính để truy xuất id đối tượng",
    //             'attribute_objectids_object_id_empty'
    //         );
    //     }
    //
    //     $moduleName = VSModule::parseName($object);
    //     $sql = "SELECT ".$this->_objectPrefix."object_id AS id FROM ".$this->_tableObject.
    //         " WHERE ".$this->_objectPrefix."object_type=".$this->doQuote($moduleName).
    //         " AND ".$this->_objectPrefix."attribute_id=".intval($id).
    //         " AND ".$this->_objectPrefix."value IN (".VSString::implode(",",$values,"'%s'").")";
    //
    //     if(empty($limit)) $limit = intval(VSSetting::s('attribute_object_limit',12));
    //     $data = $this->getPagingByCustomSQL($sql,$limit);
    //
    //     $ids = array();
    //     foreach ($data as $row) {
    //         $ids[] = $row['id'];
    //     }
    //
    //     return $ids;
    // }

    // /**
    //  * get values of object link to attribute by object and object id
    //  * @param  string|object  $object   string name of object or instance of object
    //  * @param  integer        $objectId object id
    //  * @return array                    return array of list values with keys are attribute id
    //  */
    // public function getValuesByObject($object = '', $objectId = 0)
    // {
    //     if (empty($object) || empty($objectId)) {
    //         VSDebug::logError('Get attribute values by object error: object or objectId is empty.');
    //         return;
    //     }
    //
    //     // Identify class name
    //     if (is_object($object)) {
    //         $className = get_class($object);
    //     } else {
    //         $className = $object;
    //     }
    //
    //     $moduleName = VSModule::parse($className);
    //     $objectId   = intval($objectId);
    //
    //     $joinSql = 'SELECT `' . $this->_tableValueObject . '`.* FROM `' . $this->_tableValueObject . '` ' .
    //     'WHERE ' . $this->_objectPrefix . 'object_type = ? ' .
    //     'AND ' . $this->_objectPrefix . 'object_id = ? ';
    //
    //     $list = $this->query($joinSql, array($moduleName, $objectId));
    //     $data = array();
    //
    //     foreach ($list as $k => $v) {
    //         $data[$v[$this->_objectPrefix . 'attribute_id']] = $v[$this->_objectPrefix . 'value'];
    //     }
    //
    //     return $data;
    // }

    /**
     * Get attributes by a list of keys.
     * @param  array  $keys - List of keys to get attribute.
     * @return array       - List of VSAttributeEntity.
     */
    public function getByKeys($keys = array())
    {
        if (empty($keys) || !is_array($keys)) {
            return array();
        }

        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "key IN (" . VSString::implode(",", $keys, "'%s'") . ")" .
        " AND " . $this->_fieldPrefix . "status=1";
        $result = $this->query($sql);

        $attributes = array();
        foreach ($result as $data) {
            $attribute                          = clone $this->_entity->init($data);
            $attributes[$attribute->getId()]    = $attribute;
            $this->__keys[$attribute->getKey()] = $attribute;
        }

        $this->_items += $attributes;

        return $attributes;
    }

    /**
     * Get all attributes that allow to apply filters.
     * @param integer $groupId - Just get attribute that belong to a group with specified id.
     * @return array - List of VSAttributeEntity.
     */
    public function getByFilter($groupId = 0)
    {
        $sql = "SELECT a.* FROM " . $this->_tableName . " a ";

        $condition = array();
        if (!empty($groupId)) {
            $sql .= "LEFT JOIN " . $this->_tableAttributeGroup . " ag " .
            "ON ag." . $this->_attributeGroupPrefix . "attribute_id=a." . $this->_primaryKey . " ";
            $condition[] = "ag." . $this->_attributeGroupPrefix . "group_id=" . intval($groupId);
        }

        $condition[] = "a." . $this->_fieldPrefix . "apply_filter=1 AND a." . $this->_fieldPrefix . "status=1";

        $sql .= "WHERE " . VSString::implode(" AND ", $condition);
        $data = $this->query($sql);

        $attributes = array();
        foreach ($data as $row) {
            $attribute                          = clone $this->_entity->init($row);
            $attributes[$attribute->getId()]    = $attribute;
            $this->__keys[$attribute->getKey()] = $attribute;
        }

        $this->_items += $attributes;

        $this->_modelItem->loadForAttributes($attributes);

        return $attributes;
    }

    /**
     * Get attribute by a key.
     * @param  string $key - Attribute key.
     * @return boolean|VSAttributeEntity - Return object attribute entity if key exists, otherwise false
     */
    public function getByKey($key = '')
    {
        if (empty($key)) {
            return false;
        }

        if (isset($this->__keys[$key])) {
            return $this->__keys[$key];
        }

        $result = $this->first(array(),
            array(
                $this->_fieldPrefix . 'key'    => $key,
                $this->_fieldPrefix . 'status' => 1,
            )
        );

        if ($result) {
            $item                          = clone $this->_entity->init($result);
            $this->__keys[$item->getKey()] = $this->_items[$item->getId()] = $item;
            return $item;
        }

        return false;
    }
}
