<?php
/**
 * Class VSUserGroupModel
 */

class VSUserGroupModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'usergroups';
    protected $_primaryKey = 'usergroups_id';
    protected $_usergroups = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSUserGroupEntity');
    }

    public function getAll() {
        $usersData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($usersData as $k => $v) {
            $usergroupItem = clone $this->_entity->init($v);
            $this->_usergroups[$usergroupItem->getId()] = $usergroupItem;
        }

        return $this->_usergroups;
    }
}
