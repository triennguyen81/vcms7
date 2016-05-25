<?php
/**
 * Class VSUserModel
 */

class VSUserModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'users';
    protected $_primaryKey = 'users_id';
    protected $_users = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSUserEntity');
    }

    public function getAll() {
        $usersData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($usersData as $k => $v) {
            $userItem = clone $this->_entity->init($v);
            $this->_users[$userItem->getId()] = $userItem;
        }

        return $this->_users;
    }
    public function add($data = array()) {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        $itemId = parent::add($data);

        $this->end();

        return $itemId;
    }
}

