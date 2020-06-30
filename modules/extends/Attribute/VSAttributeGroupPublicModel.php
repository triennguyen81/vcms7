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

require_once __DIR__ . DS . 'Trait' . DS . 'VSGroup' . PHP_EXT;

class VSAttributeGroupPublicModel extends VSModelPublic
{
    use VSAttributeGroupModelTrait;
    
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
    private $__keys = [];

    /**
     * Store retrieved attribute group already loaded for object.
     * @var array
     */
    private $__objects = [];

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }
    
    /**
     * Get attribute groups by specified category.
     *
     * @param VSCategoryEntity $category
     * @return array|null
     */
    public function getByCategory(VSCategoryEntity $category):?array {
        $modelCategory = VSModel::load('Category');
        $modelCategoryObject = VSModel::load($modelCategory, 'Object');

        $prefixCategoryObject = 'categories_objects_';
        $data = $modelCategoryObject->get([], [
            $prefixCategoryObject.'object_type' => 'AttributeGroup',
            $prefixCategoryObject.'category_id' => $category->getId()
        ]);

        if(empty($data)) return [];
        
        $groupIds = [];
        foreach($data as $row) {
            $groupIds[] = $row[$prefixCategoryObject.'object_id'];
        }
        
        return $this->getByIds($groupIds);
    }

    /**
     * Loading groups for list of objects.
     * @param  array  $objects - List of objects.
     * @return array          - List of objects with loaded group.
     */
    public function loadByObjects($objects = []):array
    {
        if (empty($objects)) {
            return [];
        }

        $moduleName = VSModule::parseName(current($objects));

        $sql        = 'SELECT g.*, gro.' . $this->_objectPrefix . 'object_id AS id FROM ' . $this->_tableName . ' g
            LEFT JOIN ' . $this->_tableObject . ' gro
                ON gro.' . $this->_objectPrefix . 'group_id = g.' . $this->_primaryKey .'
            WHERE gro.' . $this->_objectPrefix . 'object_type = ' . $this->doQuote($moduleName) .'
                AND gro.' . $this->_objectPrefix . 'object_id IN (' . VSString::implode(', ', VSArray::keys($objects)) . ')';
        $data = $this->query($sql);

        $groups = [];
        foreach ($data as $row) {
            $group = $this->parseEntity($row);
            $objects[$row['id']]->setAttributeGroup($group);
            $groups[$group->getId()] = $group;
        }

        return $groups;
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
            return [];
        }

        $groupId = intval($groupId);

        $elms['columns']  = [$this->_objectPrefix . 'object_id'];
        $elms['pagesize'] = $limit;

        $moduleName    = VSModule::parseName($object);
        $elms['where'] = array(
            $this->_objectPrefix . 'group_id'    => $groupId,
            $this->_objectPrefix . 'object_type' => $moduleName,
        );

        $elms['order'] = $this->_objectPrefix . 'object_id DESC';
        $elms['table'] = $this->_tableObject;

        $data = $this->getPagingData($elms);

        $ids = [];
        foreach ($data as $row) {
            $ids[] = $row[$this->_objectPrefix . 'object_id'];
        }

        return $ids;
    }

    /**
     * Get list of groups by specified keys.
     *
     * @param array $keys
     * @return array
     * @throws VSException
     */
    public function getByKeys($keys = []):array
    {
        if (empty($keys) || !is_array($keys)) {
            throw new VSException(__METHOD__ . ' - Keys are empty or not an array');
        }

        $sql = 'SELECT * FROM ' . $this->_tableName .'
            WHERE ' . $this->_fieldPrefix . 'key IN (' . VSString::implode(',', $keys, '\'%s\'') . ')
            AND ' . $this->_fieldPrefix . 'status = 1';
        $data = $this->query($sql);

        $groups = [];
        foreach ($data as $row) {
            $group                          = $this->parseEntity($row);
            $groups[$group->getId()]        = $group;
            // Assign to keys for later load from cache
            $this->__keys[$group->getKey()] = $group;
        }

        return $groups;
    }

    /**
     * Get a group by specified key.
     *
     * @param string $key
     * @return VSAttributeGroupEntity|null
     */
    public function getByKey($key = ''):?VSAttributeGroupEntity
    {
        if (empty($key)) {
            return null;
        }
        // If group already loaded, get from cache
        if (isset($this->__keys[$key])) {
            return $this->__keys[$key];
        }

        $data = $this->first([], [
                $this->_fieldPrefix . 'key'    => $key,
                $this->_fieldPrefix . 'status' => 1,
        ]);

        if ($data) {
            $item                          = $this->parseEntity($data);
            $this->__keys[$item->getKey()] = $item;

            return $item;
        }

        return null;
    }

    /**
     * Get all group by specified module.
     *
     * @param mixed $object - object to identify module or name of module.
     * @return array|null
     */
    public function getByModule($object = ''):?array
    {
        if (empty($object)) {
            return null;
        }

        $moduleName = VSModule::parseName($object);

        $sql = 'SELECT g.* FROM ' . $this->_tableName . ' g
            LEFT JOIN ' . $this->_tableObject . ' go
                ON g.' . $this->_primaryKey . ' = go.' . $this->_objectPrefix . 'group_id
            WHERE ' . $this->_objectPrefix . 'object_type = ?
                AND ' . $this->_objectPrefix . 'object_id = 0
            ORDER BY ' . $this->_fieldPrefix . 'order DESC, ' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql, [$moduleName]);

        $groups = [];
        foreach ($data as $row) {
            $item                 = $this->parseEntity($row);
            $groups[$item->getId()] = $item;
        }

        return $groups;
    }
}
