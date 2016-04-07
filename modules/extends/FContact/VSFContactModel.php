<?php
/**
 * Class VSFContactModel
 */

class VSFContactModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'fcontacts';
    protected $_primaryKey = 'fcontacts_id';
    protected $_fcontacts = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSFContactEntity');
    }

    public function getAll() {
        $fcontactsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($fcontactsData as $k => $v) {
            $fcontactItem = clone $this->_entity->init($v);
            $this->_fcontacts[$fcontactItem->getId()] = $fcontactItem;
        }

        return $this->_fcontacts;
    }
}
