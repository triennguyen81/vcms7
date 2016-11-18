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

    protected $_tableGroup = TABLE_PREFIX.'users_groups';
    protected $_groupPrefix = 'users_groups_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Add an user. Override method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = array()) {
        $this->start();
        parent::setNoCommit();
        $userId = parent::add($data);

        if(!empty($data['user_groups']))
            $this->addGroups($userId, $data['user_groups']);

        $this->end();
        return $userId;
    }

    /**
     * Remove list of groups that user is belong to.
     * @param  integer $userId   - User id.
     * @param  array   $groupIds - List of group id.
     * @return boolean
     */
    public function removeGroups($userId = 0, $groupIds = array()) {
        if(empty($groupIds)) return;

        $sql = "DELETE FROM ".$this->_tableGroup.
            " WHERE ".$this->_groupPrefix."user_id = ?".
            " AND ".$this->_groupPrefix."group_id IN(".VSString::implode(",",$groupIds).")";

        $result = $this->query($sql,array($userId));
        if($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - There was an error while removing user from groups");
        }

        return true;
    }

    /**
     * Add groups to a users.
     * @param  integer $userId   - User id.
     * @param  array   $groupIds - List of groups' id.
     * @return boolean
     */
    public function addGroups($userId = 0, $groupIds = array()) {
        if(empty(VSSetting::s('user_use_group',0)) || empty($groupIds)) return;

        if(empty($userId)) {
            $this->back();
            throw new VSException(__METHOD__." - User id is empty");
        }

        // Start building mass insert query
        $data = array(
            $this->_groupPrefix . 'user_id' => $userId,
        );

        $arrValues = $arrBind = array();
        foreach ($groupIds as $id) {
            $data[$this->_groupPrefix . 'group_id']        = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableGroup . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__." - Add groups to user error");
        }

        return true;
    }

    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
    }

    public function filter($filters = array()) {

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

        $user                         = $this->parseEntity(current($data));
        $this->_items[$user->getId()] = $user;

        return $user;
    }

    /**
     * Login an user.
     * @param  array  $data - Input login data.
     */
    public function login($data = array()) {
        try {
            // Get user by email
            $user = $this->model->getByEmail($data['email']);
        }
        catch(VSException $e) {
            throw new VSException(
                "Chưa có thành viên nào được đăng ký bằng email này.",
                'user_login_error_email_not_exist'
            );
        }

        if (!$user->getStatus()) {
            throw new VSException(
                "Tài khoản của bạn đang bị vô hiệu hóa, vui lòng liên hệ với quản trị website để kích hoạt lại.",
                'user_login_account_disable'
            );
        }

        if (!VSPassword::verify($data['password'], $user->getPassword())) {
            throw new VSException(
                "Mật khẩu không đúng. Vui lòng thử lại!",
                'user_login_wrong_password'
            );
        }

        $this->createLoggedInSession($user->getId());
    }

    public function createLoggedInSession($userId = 0)
    {
        if (empty($userId)) {
            throw new VSException("Không xác định được id tài khoản",'user_id_empty');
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
