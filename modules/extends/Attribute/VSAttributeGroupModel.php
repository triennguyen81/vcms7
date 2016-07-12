<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_group';
    protected $_primaryKey  = 'attribute_group_id';
    protected $_fieldPrefix = 'attribute_group_';

    protected $_attributes = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeGroupEntity');
    }

    public function getAll()
    {
        $attributesData = $this->get(array(), array(), "LIMIT 0,10");
        foreach ($attributesData as $k => $v) {
            $attributeItem                              = clone $this->_entity->init($v);
            $this->_attributes[$attributeItem->getId()] = $attributeItem;
        }

        return $this->_attributes;
    }

}
