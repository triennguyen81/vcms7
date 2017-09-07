<?php
/**
 * Class VSMNModel
 */

class VSMNModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'mnks';
    protected $_primaryKey = 'mnks_id';
    protected $_mnks = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSMNEntity');
    }

    public function getAll() {
        $mnksData = $this->get(array(),array(),'LIMIT 0,10');
        foreach($mnksData as $k => $v) {
            $mnkItem = clone $this->_entity->init($v);
            $this->_mnks[$mnkItem->getId()] = $mnkItem;
        }

        return $this->_mnks;
    }
}
