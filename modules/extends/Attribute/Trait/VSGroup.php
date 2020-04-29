<?php
/**
 * Class VSAttributeGroupModelTrait
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

trait VSAttributeGroupModelTrait
{
    protected $_tableAttributeGroup  = TABLE_PREFIX . 'attributes_groups';
    protected $_prefixAttributeGroup = 'attributes_groups_';

    protected $_tableObject  = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_prefixObject = 'attribute_groups_objects_';

    /**
     * Get a group by specified object.
     * @param  string  $object   - Object type.
     * @param  integer $objectId - Id of object.
     * @return VSEntity            - Group of object.
     */
    public function getByObject($object = null, $objectId = 0):?VSAttributeGroupEntity
    {
        if (empty($object)) {
            return null;
        }

        if (empty($objectId) && $object instanceof VSEntity) {
            $objectId = $object->getId();
            $moduleName = $object->getModuleName();
        }

        if (empty($objectId)) {
            return null;
        }

        $objectId   = intval($objectId);

        if (isset($this->__objects[$moduleName][$objectId])) {
            return $this->__objects[$moduleName][$objectId];
        }

        $sql = 'SELECT g.* FROM '.$this->_tableObject.' go
            LEFT JOIN '.$this->_tableName.' g
                ON g.'.$this->_primaryKey.' = go.'.$this->_prefixObject.'group_id
            WHERE go.'.$this->_prefixObject . 'object_type = '.$this->doQuote($moduleName).'
                AND go.'.$this->_prefixObject . 'object_id = '.$objectId.'
            LIMIT 0,1';
        $data = $this->query($sql);

        if(empty($data)) return null;

        $group = $this->parseEntity(VSArray::first($data));
        $this->__objects[$moduleName][$objectId] = $group;

        return $group;
    }
}
