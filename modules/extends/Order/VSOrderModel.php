<?php
/**
 * Class VSOrderModel
 */

class VSOrderModel extends VSModelBackend
{
    protected $_tableName         = TABLE_PREFIX . 'orders';
    protected $_primaryKey        = 'orders_id';
    protected $_fieldPrefix       = 'orders_';
    protected $_objectTableName   = TABLE_PREFIX . 'orders_objects';
    protected $_objectFieldPrefix = 'orders_objects_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $list = $this->all();
        $data = array();

        foreach ($list as $k => $v) {
            $item                                 = clone $this->_entity->init($v);
            $data[$v[$this->_primaryKey]]         = $item;
            $this->_items[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }
}
