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

    public function checkExistEmail($email = '', $except = '')
    {
        if (empty($email)) {
            return 0;
        }

        $where = $this->_fieldPrefix . "email='$email'";

        if (!empty($except)) {
            $where .= 'AND ' . $this->_fieldPrefix . "email!='$except'";
        }

        return $this->count($where);
    }

    public function getByEmail($email, $status = '')
    {
        $where = array($this->_fieldPrefix . 'email' => $email);
        if ($status != '') {
            $where = array_merge($where, array($this->_status => $status));
        }
        $data = $this->get(array(), $where);

        if (empty($data)) {
            return false;
        }

        $user                         = $this->getEntity(current($data));
        $this->_items[$user->getId()] = $user;

        return $user;
    }

    public function createLoginedSession($userId = 0)
    {
        if (empty($userId)) {
            VSDebug::logError('Tạo session cho thành viên đăng nhập thất bại do user id rỗng.');
            return false;
        }

        VSSession::set($this->_primaryKey, $userId);
    }

    public function getUserLogined()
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

    public function removeLogined()
    {
        if (VSSession::get($this->_primaryKey)) {
            VSSession::forget($this->_primaryKey);
        }
    }

}
