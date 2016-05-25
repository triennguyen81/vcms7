<?php
/**
 * Class VSOrderModel
 */

class VSOrderModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'orders';
    protected $_primaryKey = 'orders_id';
    protected $_orders = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll() {
        $ordersData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($ordersData as $k => $v) {
            $orderItem = clone $this->_entity->init($v);
            $this->_orders[$orderItem->getId()] = $orderItem;
        }

        return $this->_orders;
    }
}
