<?php
/**
 * Class VSCostModel
 */

class VSCostModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'costs';
    protected $_primaryKey = 'costs_id';
    protected $_costs = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSCostEntity');
    }

    public function getAll() {
        $costsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($costsData as $k => $v) {
            $costItem = clone $this->_entity->init($v);
            $this->_costs[$costItem->getId()] = $costItem;
        }

        return $this->_costs;
    }
}
