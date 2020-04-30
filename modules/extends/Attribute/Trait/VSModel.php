<?php
/**
 * Class VSAttributeTrait
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once VS_EXTEND_PATH.'Attribute'.DS.'Type'.DS.'VSAttribute'.PHP_EXT;
require_once VS_EXTEND_PATH.'Attribute'.DS.'Type'.DS.'VSVisibility'.PHP_EXT;
require_once VS_EXTEND_PATH.'Attribute'.DS.'VSAttribute'.PHP_EXT;

trait VSAttributeModelTrait
{
    protected $_tableGroup = TABLE_PREFIX.'attribute_groups';
    protected $_groupPrefix = 'attribute_groups_';

    protected $_tableAttributeGroup       = TABLE_PREFIX . 'attributes_groups';
    protected $_attributeGroupPrefix = 'attributes_groups_';

    protected $_tableObject       = TABLE_PREFIX . 'attributes_objects';
    protected $_prefixObject = 'attributes_objects_';

    protected $_tableGroupObject       = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_prefixGroupObject = 'attribute_groups_objects_';

    /**
     * Get attribute by group attribute id
     * @param  integer $groupId group attribute id
     * @return array             return array object attribute entity, empty array if group attribute id empty
     */
    public function getByGroupId($groupId = 0, $filters = [])
    {
        if (empty($groupId)) {
            VSDebug::logError('Get attributes by group id error: group id is empty');
            return [];
        }

        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableAttributeGroup . ' ag
                ON a.' . $this->_primaryKey . ' = ag.' . $this->_attributeGroupPrefix . 'attribute_id ';

        $condition   = [];
        $condition[] = 'ag.' . $this->_attributeGroupPrefix . 'group_id = ' . intval($groupId);
        if (!empty($filters['types'])) {
            $condition[] = 'a.' . $this->_fieldPrefix . 'type IN (' . VSString::implode(',', $filters['types']) . ')';
        }

        if(isset($filters['visibility'])) {
            $condition[] = 'a.'.$this->_fieldPrefix.'hidden = '.$filters['visibility'];
        }

        $sql .= 'WHERE ' . VSString::implode(' AND ', $condition) . '
            ORDER BY ' . $this->_fieldPrefix . 'order DESC';

        $data = $this->query($sql);

        $attributes = $this->parseEntities($data);

        if (!isset($filters['load_item']) || $filters['load_item'] !== false) {
            $this->modelItem->loadByAttributes($attributes);
        }

        return $attributes;
    }

    /**
     * Load attributes and theirs value for list of objects.
     * @param  array  $objects - List of VSEntity objects.
     * @return array          - VSEntity objects with loaded attributes and their values.
     */
    public function loadByObjects($objects = [])
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSArray::first($objects)->getModuleName();
        $objectIds  = VSArray::keys($objects);

        // If attributes of object type not loaded. Load it.
        $attributes = $this->getByObjectType($moduleName);

        $sql = 'SELECT * FROM ' . $this->_tableObject . '
            WHERE ' . $this->_prefixObject . 'object_type = ?
            AND ' . $this->_prefixObject . 'object_id IN (' . VSString::implode(',', VSArray::parseInt($objectIds)) . ')';

        $data = $this->query($sql, [$moduleName]);

        $attributeItemIds = [];
        foreach ($data as $row) {
            $attribute       = $attributes[$row[$this->_prefixObject . 'attribute_id']];
            $objectAttribute = new VSAttribute();
            $objectAttribute->setEntity($attribute);

            $object = $objects[$row[$this->_prefixObject . 'object_id']];
            $object->addAttribute($objectAttribute);

            // If attribute type is having item type, save item ids
            if (in_array($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                $attributeItemIds[] = $row[$this->_prefixObject . 'value'];
            }

            $objectAttribute->setValue($row[$this->_prefixObject . 'value']);
        }

        // Load attribute items
        if (!empty($attributeItemIds)) {
            $this->modelItem->loadByIds($attributeItemIds, $attributes);
        }
    }
}
