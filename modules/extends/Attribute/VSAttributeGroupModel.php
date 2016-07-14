<?php
/**
 * Class VSAttributeModel
 */

class VSAttributeGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_groups';
    protected $_primaryKey  = 'attribute_groups_id';
    protected $_fieldPrefix = 'attribute_groups_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeGroupEntity');
    }

    public function getAll()
    {
        $list = $this->get();
        $data = array();

        foreach ($attributesData as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

}
