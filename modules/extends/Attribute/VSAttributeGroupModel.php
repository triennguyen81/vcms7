<?php
/**
 * Class VSAttributeGroupModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSAttributeGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_groups';
    protected $_primaryKey  = 'attribute_groups_id';
    protected $_fieldPrefix = 'attribute_groups_';

    protected $_tableDataName   = TABLE_PREFIX . 'attributes_groups_data';
    protected $_dataFieldPrefix = 'attributes_groups_data_';

    protected $_tableObjectsName   = TABLE_PREFIX . 'attributes_groups_objects';
    protected $_objectsFieldPrefix = 'attributes_groups_objects_';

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
     * Get list of objects' id has same attribute group.
     * @param  integer $groupId - Specified group Id to get objects' id.
     * @return array           - List of objects' id.
     */
    public function getObjectIdsById($groupId = 0, $object = null) {
        if(empty($groupId)) return array();

        $groupId = intval($groupId);
        $where = array($this->_objectsFieldPrefix.'group_id' => $groupId);
        if(!empty($object)) {
            $moduleName = VSModule::parseModuleName($object);
            $where[$this->_objectsFieldPrefix.'object_type'] = $moduleName;
        }

        $data = $this->get(array($this->_objectsFieldPrefix."object_id"),$where,'',$this->_tableObjectsName);
        $ids = array();
        foreach($data as $row) {
            $ids[] = $row[$this->_objectsFieldPrefix.'object_id'];
        }

        return $ids;
    }

    public function getAll()
    {
        $list = $this->get(array(), array(),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_primaryKey . ' DESC'
        );
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function getAllSet()
    {
        $list = $this->get(array(),
            array($this->_fieldPrefix . 'parent_id' => 0),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_primaryKey . ' DESC'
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

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_tableObjectsName . ' ON ' .
        $this->_tableName . '.' . $this->_primaryKey . '=' . $this->_tableObjectsName . '.' . $this->_objectsFieldPrefix . 'group_id ' .
        'WHERE ' . $this->_objectsFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectsFieldPrefix . 'object_id = 0 ' .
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
    public function getByObject($object = '', $objectId = 0)
    {
        if (empty($object) || empty($objectId)) {
            return false;
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);

        if(isset($this->__objects[$moduleName][$objectId])) {
            return $this->__objects[$moduleName][$objectId];
        }

        $result = $this->get(
            array($this->_objectsFieldPrefix . 'group_id'),
            array(
                $this->_objectsFieldPrefix . 'object_type' => $moduleName,
                $this->_objectsFieldPrefix . 'object_id'   => $objectId,
            ),
            'LIMIT 1',
            $this->_tableObjectsName
        );

        if (isset($result[0][$this->_objectsFieldPrefix . 'group_id'])) {
            $item = $this->getItem($result[0][$this->_objectsFieldPrefix . 'group_id']);
            $this->__objects[$moduleName][$objectId] = $item;
            return $item;
        }

        return false;
    }

    public function getObjectClassById($groupId = 0)
    {
        $list = $this->get(
            array($this->_objectsFieldPrefix . 'object_type'),
            array(
                $this->_objectsFieldPrefix . 'object_id' => 0,
                $this->_objectsFieldPrefix . 'group_id'  => intval($groupId),
            ),
            '',
            $this->_tableObjectsName
        );
        $data = array();

        foreach ($list as $v) {
            $data[] = $v[$this->_objectsFieldPrefix . 'object_type'];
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

    public function addData($listAttributeIds = array(), $groupId)
    {
        if (empty($groupId)) {
            return;
        }

        $groupId = intval($groupId);

        // Beginning transaction
        $this->start();

        $selectSql = 'SELECT COUNT(' . $this->_dataFieldPrefix . 'attribute_id) as c ' .
        'FROM `' . $this->_tableDataName . '` WHERE `' .
        $this->_dataFieldPrefix . 'group_id` = ' . $groupId;

        $result = $this->query($selectSql);

        if ($result[0]['c'] > 0) {
            // First deleting old attributes of group
            $deleteSql = 'DELETE FROM `' . $this->_tableDataName . '` WHERE `' .
            $this->_dataFieldPrefix . 'group_id`=?';
            $result = $this->query($deleteSql, array($groupId));
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add attribute group data: delete old attributes of group. SQL: ' . $deleteSql);
                return;
            }
        }

        if (!empty($listAttributeIds)) {
            $data = array(
                $this->_dataFieldPrefix . 'group_id' => $groupId,
            );
            $arrValues = $arrBind = array();
            foreach ($listAttributeIds as $value) {
                $data[$this->_dataFieldPrefix . 'attribute_id'] = intval($value);

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->_tableDataName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add attribute group data: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

    /**
     * Check if an object has attribute group yet.
     * @param  string  $object   - Object type.
     * @param  integer $objectId - Id of object.
     * @param  integer $groupId  - Id of group.
     * @return boolean           - Result.
     * @author BabyWolf (Tony Nguyen)
     */
    public function hasGroup($object = '', $objectId = 0, $groupId = 0) {
        if (empty($groupId) || empty($object) || empty($objectId)) {
            VSDebug::logError('Add attribute group object error: some parameter is empty');
            return false;
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);
        $groupId    = intval($groupId);

        $sql = "SELECT COUNT(*) as numrows FROM ".$this->_tableObjectsName.
            " WHERE ".$this->_objectsFieldPrefix."group_id=".$groupId.
            " AND ".$this->_objectsFieldPrefix."object_type=".$this->doQuote($moduleName).
            " AND ".$this->_objectsFieldPrefix."object_id=".$objectId;

        $result = current($this->query($sql));
        if(!empty($result['numrows'])) return true;

        return false;
    }

    /**
     * Add an object to attribute group.
     * @param  string  $object   - Object type.
     * @param  integer $objectId - Id of object.
     * @param  integer $groupId  - Group id.
     */
    public function addObject($object = '', $objectId = 0, $groupId = 0)
    {
        if (empty($groupId) || empty($object) || empty($objectId)) {
            VSDebug::logError('Add attribute group object error: some parameter is empty');
            return false;
        }

        $moduleName = VSModule::parseModuleName($object);
        $objectId   = intval($objectId);
        $groupId    = intval($groupId);

        // if ($objectEdited = $this->getByObject($object, $objectId)) {
        //     return $this->update(
        //         array($this->_objectsFieldPrefix . 'group_id' => $groupId),
        //         array(
        //             $this->_objectsFieldPrefix . 'object_type' => $moduleName,
        //             $this->_objectsFieldPrefix . 'object_id'   => $objectId,
        //         ),
        //         '', $this->_tableObjectsName
        //     );
        // }

        $data = array(
            $this->_objectsFieldPrefix . 'object_type' => $moduleName,
            $this->_objectsFieldPrefix . 'object_id'   => $objectId,
            $this->_objectsFieldPrefix . 'group_id'    => $groupId,
        );

        $id = $this->insert($data, $this->_tableObjectsName);
        if($id === false) {
            throw new VSException(__METHOD__." - Add group to object error");
        }

        return $this->getItem($groupId);
    }

    public function addModules($listModules = '', $groupId = 0)
    {
        if (empty($groupId)) {
            VSDebug::logError('Add attribute set module error: group id is empty');
            return false;
        }

        $groupId = intval($groupId);

        // Delete modules linked group
        $this->massDelete(
            array(
                $this->_objectsFieldPrefix . 'object_id' => 0,
                $this->_objectsFieldPrefix . 'group_id'  => $groupId,
            ),
            $this->_tableObjectsName
        );

        if (!empty($listModules)) {
            $data = array(
                $this->_objectsFieldPrefix . 'object_type' => '',
                $this->_objectsFieldPrefix . 'object_id'   => 0,
                $this->_objectsFieldPrefix . 'group_id'    => $groupId,
            );

            foreach ($listModules as $mod) {
                $data[$this->_objectsFieldPrefix . 'object_type'] = $mod;

                $this->insert($data, $this->_tableObjectsName);
            }
        }
    }
}
