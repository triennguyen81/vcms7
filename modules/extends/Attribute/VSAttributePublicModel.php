<?php
/**
 * Class VSAttributePublicModel
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
require_once __DIR__ . DS . 'Trait' . DS . 'VSModel.php';

class VSAttributePublicModel extends VSModelPublic
{
    use VSAttributeModelTrait;

    protected $_tableName   = TABLE_PREFIX . 'attributes';
    protected $_primaryKey  = 'attributes_id';
    protected $_fieldPrefix = 'attributes_';
    private $__objects      = [];

    private $__keys = [];

    /**
     * List of attributes value to filter.
     * @var array
     */
    private $__filters = [];
    /**
     * Soft caching loaded attributes.
     * @var array
     */
    private $__attributes = [];

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->modelItem = VSModel::load($this, 'Item');
    }

    /**
     * Get attributes by object type.
     * @param  mixed $object - String of object name or an instance of object.
     * @return array - List of VSAttributeEntity.
     */
    public function getByObjectType($object = null)
    {
        if (empty($object)) {
            return [];
        }

        $moduleName = VSModule::parseName($object);
        if (isset($this->__objects[$moduleName])) {
            return $this->__objects[$moduleName];
        }

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "WHERE " . $this->_primaryKey . " IN (" .
        "SELECT DISTINCT(" . $this->_prefixObject . "attribute_id) FROM " . $this->_tableObject .
        " WHERE " . $this->_prefixObject . "object_type=?)";
        $data = $this->query($sql, [$moduleName]);

        $attributes = $this->parseEntities($data);

        $this->_items += $attributes;
        $this->__objects[$moduleName] = $attributes;

        return $attributes;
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
    //     $sql = "SELECT ao.".$this->_prefixGroupObject."object_id as id FROM ".$this->_tableGroupObject." go ".
    //         "LEFT JOIN ".$this->_tableObject." ao ON ao.".$this->_prefixObject."object_id=go.".$this->_prefixGroupObject."object_id ".
    //         "WHERE go.".$this->_prefixGroupObject."group_id=".intval($groupId)." ".
    //         "AND ao.".$this->_prefixObject."value=".$this->doQuote($value);
    //
    //     $data = $this->getPagingByCustomSQL($sql, $limit);
    //
    //     $ids = [];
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
            return [];
        }

        $limit      = intval($limit);
        $moduleName = VSModule::parseName($object);
        $conditions = array(
            $this->_prefixObject . 'attribute_id' => $attributeId,
            $this->_prefixObject . 'object_type'  => $moduleName,
        );

        if (!empty($value)) {
            $conditions[$this->_prefixObject . 'value'] = $value;
        }

        $data = $this->getPaging(array(
            'columns'  => [$this->_prefixObject . 'object_id'],
            'where'    => $conditions,
            'order'    => $this->_prefixObject . "object_id DESC",
            'table'    => $this->_tableObject,
            'pagesize' => $limit,
        ));

        $ids = [];
        foreach ($data as $row) {
            $ids[] = $row[$this->_prefixObject . 'object_id'];
        }

        return $ids;
    }

    /**
     * Get attributes by a list of keys.
     * @param  array  $keys - List of keys to get attribute.
     * @return array       - List of VSAttributeEntity.
     */
    public function getByKeys($keys = [])
    {
        if (empty($keys) || !is_array($keys)) {
            return [];
        }

        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "key IN (" . VSString::implode(",", $keys, "'%s'") . ")" .
        " AND " . $this->_fieldPrefix . "status=1";
        $result = $this->query($sql);

        $attributes = [];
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

        $condition = [];
        if (!empty($groupId)) {
            $sql .= "LEFT JOIN " . $this->_tableAttributeGroup . " ag " .
            "ON ag." . $this->_attributeGroupPrefix . "attribute_id=a." . $this->_primaryKey . " ";
            $condition[] = "ag." . $this->_attributeGroupPrefix . "group_id=" . intval($groupId);
        }

        $condition[] = "a." . $this->_fieldPrefix . "apply_filter=1 AND a." . $this->_fieldPrefix . "status=1";

        $sql .= "WHERE " . VSString::implode(" AND ", $condition);
        $data = $this->query($sql);

        $attributes = [];
        foreach ($data as $row) {
            $attribute                          = clone $this->_entity->init($row);
            $attributes[$attribute->getId()]    = $attribute;
            $this->__keys[$attribute->getKey()] = $attribute;
        }

        $this->_items += $attributes;

        $this->modelItem->loadByAttributes($attributes);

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
            return null;
        }

        if (isset($this->__keys[$key])) {
            return $this->__keys[$key];
        }

        $data = $this->first([],[
                $this->_fieldPrefix . 'key'    => $key,
                $this->_fieldPrefix . 'status' => 1,
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }
}
