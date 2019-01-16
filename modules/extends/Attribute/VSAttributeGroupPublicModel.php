<?php
/**
 * Class VSAttributeGroupModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSAttributeGroupPublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_groups';
    protected $_primaryKey  = 'attribute_groups_id';
    protected $_fieldPrefix = 'attribute_groups_';

    protected $_tableAttributeGroup  = TABLE_PREFIX . 'attributes_groups';
    protected $_attributeGroupPrefix = 'attributes_groups_';

    protected $_tableObject  = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_objectPrefix = 'attribute_groups_objects_';

    /**
     * Store loaded group by keys.
     * @var array
     */
    private $__keys = array();

    /**
     * Store retrieved attribute group already loaded for object.
     * @var array
     */
    private $__objects = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeGroupEntity');
    }

    /**
     * Loading groups for list of objects.
     * @param  array  $objects - List of objects.
     * @return array          - List of objects with loaded group.
     */
    public function loadByObjects($objects = array())
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(current($objects));
        $sql        = "SELECT g.*, gro." . $this->_objectPrefix . "object_id AS id FROM " . $this->_tableName . " g" .
        " LEFT JOIN " . $this->_tableObject . " gro" .
        " ON gro." . $this->_objectPrefix . "group_id=g." . $this->_primaryKey .
        " WHERE gro." . $this->_objectPrefix . "object_type=" . $this->doQuote($moduleName) .
        " AND gro." . $this->_objectPrefix . "object_id IN (" . VSString::implode(", ", VSArray::keys($objects)) . ")";
        $data = $this->query($sql);
        foreach ($data as $row) {
            $group = clone $this->_entity->init($row);
            $objects[$row['id']]->setAttributeGroup($group);
        }

        return $objects;
    }

    /**
     * Get list of object id by attribute id.
     * @param  integer $attributeId - Attribute id.
     * @param  mixed  $object      - String object name or instance of object.
     * @param  string  $value       - Value to filter.
     * @return array               - List of object id.
     */
    public function getObjectIdsById($groupId = 0, $object = null, $limit = 12)
    {
        if (empty($groupId) || empty($object)) {
            return array();
        }

        $groupId = intval($groupId);

        $elms['columns']  = array($this->_objectPrefix . 'object_id');
        $elms['pagesize'] = $limit;

        $moduleName    = VSModule::parseName($object);
        $elms['where'] = array(
            $this->_objectPrefix . 'group_id'    => $groupId,
            $this->_objectPrefix . 'object_type' => $moduleName,
        );

        $elms['order'] = $this->_objectPrefix . 'object_id DESC';
        $elms['table'] = $this->_tableObject;

        $data = $this->getPagingData($elms);

        $ids = array();
        foreach ($data as $row) {
            $ids[] = $row[$this->_objectPrefix . 'object_id'];
        }

        return $ids;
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

        $groups = array();
        foreach ($result as $data) {
            $group                          = clone $this->_entity->init($data);
            $groups[$group->getId()]        = $group;
            $this->__keys[$group->getKey()] = $group;
        }

        $this->_items += $groups;

        return $groups;
    }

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

    public function getByModule($object = '')
    {
        if (empty($object)) {
            return false;
        }

        $moduleName = VSModule::parseName($object);

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_tableObject . ' ON ' .
        $this->_tableName . '.' . $this->_primaryKey . '=' . $this->_tableObject . '.' . $this->_objectPrefix . 'group_id ' .
        'WHERE ' . $this->_objectPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectPrefix . 'object_id = 0 ' .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';

        $list = $this->query($joinSql, array($moduleName));
        $data = array();

        foreach ($list as $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        return $data;
    }
}
