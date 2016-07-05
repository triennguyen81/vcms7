<?php
/**
 * Class VSCurrencyModel
 */

class VSCurrencyModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'currency';
    protected $_primaryKey = 'currency_id';
    protected $_fieldPrefix = 'currency_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSCurrencyEntity');
    }

    public function getAll() {
        $list = $this->get(array(),array(),"LIMIT 0,10");
        $data = array();

        foreach($list as $k => $v) {
            $item = clone $this->_entity->init($v);

            $this->_items[$v[$this->_primaryKey]] = $item;
            $data[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }
}
