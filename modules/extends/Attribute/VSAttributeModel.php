<?php
require_once 'VSAttributeTrait.php';

/**
 * Class VSAttributeModel
 * @category Module
 * @package Attribute
 * @author Nguyen Nguyen Dinh <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSAttributeModel extends VSModelBackend
{
    use VSAttributeTrait;

    protected $_tableName   = TABLE_PREFIX . 'attributes';
    protected $_primaryKey  = 'attributes_id';
    protected $_fieldPrefix = 'attributes_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->_modelItem = VSModel::getInstance()->load($this, "VSAttributeItemModel");
    }

    /**
     * Remove all data related to object. Using with remove function of object.
     * @param  string  $object   - Object instance or name to identify module name.
     * @param  integer $objectId - Id of object.
     */
    public function removeObject($object = '', $objectId = 0)
    {
        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        $this->start();

        // Delete group object
        $sqlGroup = "DELETE FROM " . $this->_tableGroupObject .
        " WHERE " . $this->_groupObjectFieldPrefix . "object_type=?" .
        " AND " . $this->_groupObjectFieldPrefix . "object_id=?";

        $result = $this->query($sqlGroup, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - An error occur while deleting attribute group");
        }

        // Delete attributes' values
        $sqlValues = "DELETE FROM " . $this->_tableValueObject .
        " WHERE " . $this->_valueObjectFieldPrefix . "object_type=?" .
        " AND " . $this->_valueObjectFieldPrefix . "object_id=?";
        $result = $this->query($sqlGroup, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - An error occur while deleting attribute values");
        }

        // Delete attributes' values
        $sqlValues = "DELETE FROM " . $this->_tableItemObject .
        " WHERE " . $this->_itemObjectFieldPrefix . "object_type=?" .
        " AND " . $this->_itemObjectFieldPrefix . "object_id=?";
        $result = $this->query($sqlGroup, array($moduleName, $objectId));

        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - An error occur while deleting attribute values");
        }
    }

    public function removeGroup($id = 0, $groupId = 0)
    {
        $sql = "DELETE FROM " . $this->_tableAttributeGroup . " " .
        "WHERE " . $this->_attributeGroupPrefix . "attribute_id = ? " .
        "AND " . $this->_attributeGroupPrefix . "group_id = ?";

        $result = $this->query($sql, array($id, $groupId));

        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình xoá attribute khỏi group",
                'attribute_remove_group_err'
            );
        }
    }

    /**
     * Loading groups to an attribute.
     * @param  integer $id - Id of attribute want to load its groups.
     * @return VSAttributeEntity      - Item with loaded group.
     */
    public function loadGroups($id = 0)
    {
        $item = $this->getItem($id);

        // Loading group
        $sql = "SELECT g.* FROM " . $this->_tableAttributeGroup . " gd " .
        "LEFT JOIN " . $this->_tableGroup . " g " .
        "ON g." . $this->_groupFieldPrefix . "id=gd." . $this->_attributeGroupPrefix . "group_id " .
        "WHERE gd." . $this->_attributeGroupPrefix . "attribute_id = " . $item->getId();
        $result = $this->query($sql);

        $groupModel = VSModel::getInstance()->load($this, "Group");
        foreach ($result as $data) {
            $item->addParent($groupModel->getEntity($data));
        }

        return $item;
    }

    /**
     * Add an attribute.
     * @param  array $data - Attribute data.
     */
    public function add($data = array()) {
        $this->start();
        parent::setNoCommit();

        $attributeId = parent::add($data);

        $this->addGroups($attributeId, $data['attributes_groups']);
        // Add option to attribute
        $this->_modelItem->setNoCommit();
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

        $insertSql = "INSERT INTO " . $this->_tableAttributeGroup .
        " (" . VSDatabase::getColumnString($this->_attributeGroupPrefix, array_keys($data)) . ") " .
        "VALUES " . implode(",", $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Error while adding attribute to groups");
        }

        return true;
    }

    public function getAll()
    {
        $elements             = array();
        $arrWhere             = array();
        $elements['order']    = $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        $elements['pagesize'] = VSSetting::s('attribute_admin_default_pagesize', 30);
        $elements['where']    = $arrWhere;
        $list                 = $this->getPaging($elements);
        $data                 = array();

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
    public function getByGroupId($groupId = 0)
    {
        if (empty($groupId)) {
            VSDebug::logError('Get attributes by group id error: group id is empty');
            return array();
        }

        $joinSql = 'SELECT a.* FROM `' . $this->_tableName . '` a ' .
        'LEFT JOIN ' . $this->_tableAttributeGroup . ' ag ON a.' . $this->_primaryKey . '=ag.' . $this->_attributeGroupPrefix . 'attribute_id ' .
        'WHERE ag.' . $this->_attributeGroupPrefix . "group_id = " . intval($groupId);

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

    public function addValuesObject($object = '', $objectId = 0, $listValues = array())
    {
        if (empty($object) || empty($objectId)) {
            VSDebug::logError('Add attribute values object error: object or objectId is empty.');
            return;
        }

        $moduleName = VSModule::parseModuleName($object);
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
