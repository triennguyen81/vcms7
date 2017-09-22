<?php
/**
 * Class VSAttributeGroupModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.2
 */
class VSAttributeGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_groups';
    protected $_primaryKey  = 'attribute_groups_id';
    protected $_fieldPrefix = 'attribute_groups_';

    protected $_tableAttributeGroup  = TABLE_PREFIX . 'attributes_groups';
    protected $_attributeGroupPrefix = 'attributes_groups_';

    protected $_tableObject  = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_objectPrefix = 'attribute_groups_objects_';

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

    public function unplug($groupId = 0, $objectType = '', $objectId = 0)
    {
        $groupId  = intval($groupId);
        $objectId = intval($objectId);

        if (empty($groupId) || empty($objectType) || empty($objectId)) {
            throw new VSException(__METHOD__ . " - Group id, object type or object id is empty");
        }

        $this->start();
        $result = $this->massDelete(array(
            $this->_objectPrefix . "group_id"    => $groupId,
            $this->_objectPrefix . "object_type" => $objectType,
            $this->_objectPrefix . "object_id"   => $objectId,
        ), $this->_tableObject);

        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - There was an error while unpluging group from object");
        }

        $modelAttribute = VSModel::getInstance()->load("Attribute");
        $modelAttribute->removeObject($objectType, $objectId);

        $this->end();

        return true;
    }

    /**
     * Load all groups that an attribute belong to.
     * @param  VSAttributeEntity $attribute - Attribute.
     * @return [type]               [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function loadForAttribute(VSAttributeEntity $attribute)
    {
        // Loading group
        $sql = "SELECT g.* FROM " . $this->_tableAttributeGroup . " ag " .
        "LEFT JOIN " . $this->_tableName . " g " .
        "ON g." . $this->_fieldPrefix . "id=ag." . $this->_attributeGroupPrefix . "group_id " .
        "WHERE ag." . $this->_attributeGroupPrefix . "attribute_id = " . intval($attribute->getId());
        $result = $this->query($sql);

        foreach ($result as $data) {
            $attribute->addParent($this->parseEntity($data));
        }

        return $attribute;
    }

    /**
     * Get children by group id.
     * @param  integer $groupId - Group id.
     * @return array           - List of VSAttributeGroupEntity.
     */
    public function getChildren($groupId = 0)
    {
        if (empty($groupId)) {
            return array();
        }

        $groupId = intval($groupId);
        $data    = $this->get(array(), array(
            $this->_fieldPrefix . 'parent_id' => $groupId),
            "ORDER BY " . $this->_fieldPrefix . "order"
        );

        $groups = array();
        foreach ($data as $row) {
            $group                   = $this->_entity->init($row);
            $groups[$group->getId()] = $group;
        }

        return $groups;
    }

    /**
     * Edit a group. Override method of parent.
     * @param  integer $id   - Group id.
     * @param  array   $data - Data to edit.
     */
    public function edit($id = 0, $data = array())
    {
        if (empty($id)) {
            throw new VSException(__METHOD__ . " - Id is empty");
        }

        $this->start();
        parent::setNoCommit();

        parent::edit($id, $data);
        $this->__addChildGroups($id, $data);

        $this->end();
    }

    private function __addChildGroups($groupId = 0, $data = array())
    {
        // Add child groups
        if (empty($data['child_title'])) {
            return;
        }

        $groupId   = intval($groupId);
        $childData = array($this->_fieldPrefix . 'parent_id' => $groupId);
        $count     = 1;
        foreach ($data['child_title'] as $key => $title) {
            if (empty(trim($title))) {
                continue;
            }

            $childData[$this->_fieldPrefix . 'title'] = $title;
            $childData[$this->_fieldPrefix . 'key']   = VSString::slugify($data['child_key'][$key]);
            $childData[$this->_fieldPrefix . 'order'] = $count;

            parent::add($childData);
            $count++;
        }
    }

    /**
     * Add a group. Override method of parent.
     * @param  array $data
     * @return integer - Group id.
     */
    public function add($data = array())
    {
        if (empty($data)) {
            throw new VSException(__METHOD__ . " - Data is empty");
        }

        $this->start();
        parent::setNoCommit();

        $groupId = parent::add($data);
        $this->__addChildGroups($groupId, $data);

        if (isset($data['attributes'])) {
            $attributeIds = $data['attributes'];
            $this->addAttributes($groupId, $attributeIds);
        }

        if (isset($data['modules'])) {
            $moduleClasses = $data['modules'];
            $this->addModules($groupId, $moduleClasses);
        }

        $this->end();

        return $groupId;
    }

    /**
     * Get list of objects' id has same attribute group.
     * @param  integer $groupId - Specified group Id to get objects' id.
     * @return array           - List of objects' id.
     */
    public function getObjectIdsById($groupId = 0, $object = null)
    {
        if (empty($groupId)) {
            return array();
        }

        $groupId = intval($groupId);
        $where   = array($this->_objectPrefix . 'group_id' => $groupId);
        if (!empty($object)) {
            $moduleName                                  = VSModule::parseModuleName($object);
            $where[$this->_objectPrefix . 'object_type'] = $moduleName;
        }

        $data = $this->get(array($this->_objectPrefix . "object_id"), $where, '', $this->_tableObject);
        $ids  = array();
        foreach ($data as $row) {
            $ids[] = $row[$this->_objectPrefix . 'object_id'];
        }

        return $ids;
    }

    public function getAll()
    {
        $list = $this->get(array(), array(
            $this->_fieldPrefix . 'parent_id' => 0,
        ),
            'ORDER BY ' . $this->_primaryKey . ' DESC'
        );

        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function getByModule($object = '')
    {
        if (empty($object)) {
            return false;
        }

        $moduleName = VSModule::parseModuleName($object);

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

    /**
     * Get a group by specified object.
     * @param  string  $object   - Object type.
     * @param  integer $objectId - Id of object.
     * @return VSEntity            - Group of object.
     */
    public function getByObject($object = null, $objectId = 0)
    {
        if (empty($object)) {
            return false;
        }

        if (empty($objectId) && $object instanceof VSEntity) {
            $objectId = $object->getId();
        }

        if (empty($objectId)) {
            return false;
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        if (isset($this->__objects[$moduleName][$objectId])) {
            return $this->__objects[$moduleName][$objectId];
        }

        $result = $this->get(
            array($this->_objectPrefix . 'group_id'),
            array(
                $this->_objectPrefix . 'object_type' => $moduleName,
                $this->_objectPrefix . 'object_id'   => $objectId,
            ),
            'LIMIT 1',
            $this->_tableObject
        );

        if (isset($result[0][$this->_objectPrefix . 'group_id'])) {
            $item                                    = $this->getItem($result[0][$this->_objectPrefix . 'group_id']);
            $this->__objects[$moduleName][$objectId] = $item;
            return $item;
        }

        return false;
    }

    /**
     * Get list of modules' classes by a group id.
     * @param  integer $groupId - Group id.
     * @return array           - List of module classes.
     */
    public function getModuleClasses($groupId = 0)
    {
        $list = $this->get(
            array($this->_objectPrefix . 'object_type'),
            array(
                $this->_objectPrefix . 'object_id' => 0,
                $this->_objectPrefix . 'group_id'  => intval($groupId),
            ),
            '',
            $this->_tableObject
        );

        $data = array();
        foreach ($list as $v) {
            $data[] = $v[$this->_objectPrefix . 'object_type'];
        }

        return $data;
    }

    /**
     * Get attribute group default
     * @return VSAttributeGroupEntity false if group is empty
     */
    public function getDefault()
    {
        $result = $this->get(
            array($this->_primaryKey),
            array($this->_fieldPrefix . 'parent_id' => 0),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_primaryKey . ' DESC LIMIT 0,1'
        );

        if (isset($result[0][$this->_primaryKey])) {
            return $this->getItem($result[0][$this->_primaryKey]);
        }

        return false;
    }

    /**
     * Add attributes to a group.
     * @param  integer $groupId      - Group id.
     * @param  array   $attributeIds - List of attributes' id.
     */
    public function addAttributes($groupId = 0, $attributeIds = array())
    {
        if (empty($groupId)) {
            throw new VSException(__METHOD__ . " - Group id is empty.");
        }

        if (empty($attributeIds)) {
            return;
        }

        $groupId = intval($groupId);
        $data    = array(
            $this->_attributeGroupPrefix . 'group_id' => $groupId,
        );

        $arrValues = $arrBind = array();
        foreach ($attributeIds as $id) {
            $data[$this->_attributeGroupPrefix . 'attribute_id'] = intval($id);

            $arrValues = VSArray::merge(VSArray::values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableAttributeGroup . '` ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')' .
        ' VALUES ' . VSString::implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);

        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - Add attributes to group error");
        }

        return true;
    }

    /**
     * Check if an object has attribute group yet.
     * @param  string  $object   - Object type.
     * @param  integer $objectId - Id of object.
     * @param  integer $groupId  - Id of group.
     * @return boolean           - Result.
     */
    public function hasGroup($object = '', $objectId = 0, $groupId = 0)
    {
        if (empty($groupId) || empty($object) || empty($objectId)) {
            VSDebug::logError('Add attribute group object error: some parameter is empty');
            return false;
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);
        $groupId    = intval($groupId);

        $sql = "SELECT COUNT(*) as numrows FROM " . $this->_tableObject .
        " WHERE " . $this->_objectPrefix . "group_id=" . $groupId .
        " AND " . $this->_objectPrefix . "object_type=" . $this->doQuote($moduleName) .
        " AND " . $this->_objectPrefix . "object_id=" . $objectId;

        $result = current($this->query($sql));
        if (!empty($result['numrows'])) {
            return true;
        }

        return false;
    }

    /**
     * Remove all data related to object. Using with remove function of object.
     * @param  string  $object   - Object instance or name to identify module name.
     * @param  integer $objectId - Id of object.
     */
    public function removeObject($object = null, $objectId = 0)
    {
        if (empty($object)) {
            throw new VSException(__METHOD__ . " - Object is empty");
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        // Delete group object
        $sqlGroup = "DELETE FROM " . $this->_tableObject .
        " WHERE " . $this->_objectPrefix . "object_type=?" .
        " AND " . $this->_objectPrefix . "object_id=?";

        $result = $this->query($sqlGroup, array($moduleName, $objectId));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - An error occur while deleting attribute group");
        }
    }

    /**
     * Add an object to attribute group.
     * @param  string  $object   - Object type.
     * @param  integer $objectId - Id of object.
     * @param  integer $groupId  - Group id.
     */
    public function addObject($groupId = 0, $object = '', $objectId = 0)
    {
        if (empty($groupId) || empty($object)) {
            throw new VSException(__METHOD__ . " - Group id or object is empty");
        }

        if (empty($objectId) && $object instanceof VSEntity) {
            $objectId = $object->getId();
        }

        if (empty($objectId)) {
            throw new VSException(__METHOD__ . " - Object id is empty");
        }

        // Make sure group existed
        $group      = $this->getItem($groupId);
        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        // if ($objectEdited = $this->getByObject($object, $objectId)) {
        //     return $this->update(
        //         array($this->_objectPrefix . 'group_id' => $groupId),
        //         array(
        //             $this->_objectPrefix . 'object_type' => $moduleName,
        //             $this->_objectPrefix . 'object_id'   => $objectId,
        //         ),
        //         '', $this->_tableObject
        //     );
        // }

        $data = array(
            $this->_objectPrefix . 'object_type' => $moduleName,
            $this->_objectPrefix . 'object_id'   => $objectId,
            $this->_objectPrefix . 'group_id'    => $groupId,
        );

        $id = $this->insert($data, $this->_tableObject);
        if ($id === false) {
            throw new VSException(__METHOD__ . " - Add group to object error");
        }

        // return $this->getItem($groupId);
        return true;
    }

    public function removeModules($groupId = 0, $moduleClasses = array())
    {
        if (empty($groupId)) {
            throw new VSException(__METHOD__ . " - Group id is empty.");
        }

        if (empty($moduleClasses)) {
            return;
        }

        // Just make sure group exist
        $group = $this->getItem($groupId);

        if ($group instanceof VSAttributeGroupEntity) {
            $data = array(
                $this->_objectPrefix . 'object_id' => 0,
                $this->_objectPrefix . 'group_id'  => $groupId,
            );

            foreach ($moduleClasses as $class) {
                $data[$this->_objectPrefix . 'object_type'] = $class;
                $this->massDelete($data, $this->_tableObject);
            }
        }
    }

    /**
     * Remove a group and its children.
     * @param  integer $id - Id of group.
     */
    public function remove($id = 0)
    {
        if (empty($id)) {
            throw new VSException(__METHOD__ . " - Group id is empty");
        }
        $this->start();

        parent::setNoCommit();
        parent::remove($id);

        $result = $this->massDelete(array($this->_fieldPrefix . 'parent_id' => $id));
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . " - There is an error while deleting group's children");
        }

        $this->end();
    }
    /**
     * Add list of modules to group.
     * @param  integer $groupId       - Group id.
     * @param  array   $moduleClasses - List of module's classes.
     */
    public function addModules($groupId = 0, $moduleClasses = array())
    {
        if (empty($groupId)) {
            throw new VSException(__METHOD__ . " - Group id is empty.");
        }

        if (empty($moduleClasses)) {
            return;
        }

        // Just make sure group exist
        $group = $this->getItem($groupId);

        $data = array(
            $this->_objectPrefix . 'object_id' => 0,
            $this->_objectPrefix . 'group_id'  => $groupId,
        );

        foreach ($moduleClasses as $class) {
            $data[$this->_objectPrefix . 'object_type'] = $class;
            $this->insert($data, $this->_tableObject);
        }
    }
}
