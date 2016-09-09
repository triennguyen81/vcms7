<?php
/**
 * Class VSUserModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

    public function checkExistEmail($email = '', $except = '')
    {
        if (empty($email)) {
            return 0;
        }

        $where = $this->_fieldPrefix . "email = ".$this->doQuote($email);

        if (!empty($except)) {
            $where .= ' AND ' . $this->_fieldPrefix . "email <> ".$this->doQuote($except);
        }

        return $this->count($where);
    }

    public function getByEmail($email, $isActive = false)
    {
        $where = array($this->_fieldPrefix . 'email' => $email);

        if ($isActive) {
            $where = array_merge($where, array($this->_fieldPrefix.'status' => 1));
        }

        $data = $this->get(array(), $where);

        if (empty($data)) {
            throw new VSException("There is no user or user with specified email is inactive");
        }

        $user                         = $this->getEntity(current($data));
        $this->_items[$user->getId()] = $user;

        return $user;
    }

    public function createLoggedInSession($userId = 0)
    {
        if (empty($userId)) {
            throw new VSException('User id for logging in is empty');
        }

        VSSession::set($this->_primaryKey, $userId);
    }

    public function getLoggedIn()
    {
        $userId = VSSession::get($this->_primaryKey);

        if (empty($userId)) {
            return false;
        }

        try {
            return $this->getItem($userId);
        } catch (VSException $e) {
            VSDebug::logError('Get user logined error: ' . $e->message());
            VSSession::forget($this->_primaryKey);
            return false;
        }
    }

    public function removeLoggedIn()
    {
        if (VSSession::get($this->_primaryKey)) {
            VSSession::forget($this->_primaryKey);
        }
    }

}
