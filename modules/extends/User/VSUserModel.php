<?php
/**
 * Class VSUserModel
 */

class VSUserModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'users';
    protected $_primaryKey  = 'users_id';
    protected $_fieldPrefix = 'users_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
    }

    public function getAll()
    {
        $list = $this->get(array(), array(), 'LIMIT 0,10');
        $data = array();
        foreach ($list as $k => $v) {
            $item   = clone $this->_entity->init($v);
            $data[] = $item;

            $this->_items[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }

}
