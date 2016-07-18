<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeTypeModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_type';
    protected $_primaryKey  = 'attribute_type_id';
    protected $_fieldPrefix = 'attribute_type_';

    protected $_attributes = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeTypeEntity');
    }

    public function getAll()
    {
        $sqlString = "SELECT * FROM " . $this->_tableName;
        $data      = $this->query($sqlString);
        foreach ($data as $k => $v) {
            $attributeItem                              = clone $this->_entity->init($v);
            $this->_attributes[$attributeItem->getId()] = $attributeItem;
        }

        return $this->_attributes;
    }
    // public function getListType()
    // {
    //     $sqlString = "SELECT * FROM " . $this->_tableName;

    //     $data = $this->query($sqlString);
    //     $list = array();
    //     foreach ($data as $k => $v) {
    //         $list[] = $v[$this->_fieldTypefix . 'title'];
    //     }
    //     ddd($list);
    //     return $this->_attributes;
    // }
}
