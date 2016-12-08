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

        if(!empty($data['user_groups'])) {
            $this->addGroups($userId, $data['user_groups']);
        }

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

    public function getAll($filters = array())
    {
        $sql = "SELECT u.* FROM " . $this->_tableName . " u ";
        /**
         * Build condition
         */
        $condition   = array();
        // First name and last name
        if(isset($filters['search']) && !empty($filters['search'])) {
            $condition[] = "MATCH(u.".$this->_fieldPrefix."first_name,u.".$this->_fieldPrefix."last_name) ".
                "AGAINST(".$this->doQuote($filters['search'])." IN NATURAL LANGUAGE MODE)";
        }
        // Ignore ids
        if (isset($filters['ignore_ids']) && !empty($filters['ignore_ids'])) {
            $condition[] = "u." . $this->_primaryKey . " NOT IN(" . VSString::implode(",", $filters['ignore_ids']) . ")";
        }
        // From date filter
        if(isset($filters['from_day']) && !empty($filters['from_day'])
        && isset($filters['from_month']) && !empty($filters['from_month'])) {
            $fromBirthday = VSDatetime::createFromFormat("d/m",$filters['from_day']."/".$filters['from_month']);
            $condition[] = "DATE_FORMAT(".$this->_fieldPrefix."birthday,'%m-%d')>=".$this->doQuote($fromBirthday->format("m-d"));
        }
        elseif(isset($filters['from_day']) && !empty($filters['from_day'])) {
            $fromBirthday = VSDatetime::createFromFormat("d",$filters['from_day']);
            $condition[] = "DATE_FORMAT(".$this->_fieldPrefix."birthday,'%d')>=".$this->doQuote($fromBirthday->format("d"));
        }
        elseif(isset($filters['from_month']) && !empty($filters['from_month'])) {
            $fromBirthday = VSDatetime::createFromFormat("m",$filters['from_month']);
            $condition[] = "DATE_FORMAT(".$this->_fieldPrefix."birthday,'%m')>=".$this->doQuote($fromBirthday->format("m"));
        }
        // To date filter
        if(isset($filters['to_day']) && !empty($filters['to_day'])
        && isset($filters['to_month']) && !empty($filters['to_month'])) {
            $toBirthday = VSDatetime::createFromFormat("d/m",$filters['to_day']."/".$filters['to_month']);
            $condition[] = "DATE_FORMAT(".$this->_fieldPrefix."birthday,'%m-%d')<=".$this->doQuote($toBirthday->format("m-d"));
        }
        elseif(isset($filters['to_day']) && !empty($filters['to_day'])) {
            $toBirthday = VSDatetime::createFromFormat("d",$filters['to_day']);
            $condition[] = "DATE_FORMAT(".$this->_fieldPrefix."birthday,'%d')<=".$this->doQuote($toBirthday->format("d"));
        }
        elseif(isset($filters['to_month']) && !empty($filters['to_month'])) {
            $toBirthday = VSDatetime::createFromFormat("m",$filters['to_month']);
            $condition[] = "DATE_FORMAT(".$this->_fieldPrefix."birthday,'%m')<=".$this->doQuote($toBirthday->format("m"));
        }
        // Order filters
        $orderTable = TABLE_PREFIX."orders";
        $orderPrefix = "orders_";
        // Order from
        $needOrderJoin = false;
        if(isset($filters['order_time_from']) && !empty($filters['order_time_from'])) {
            $condition[] = "ot.order_time>=".$filters['order_time_from'];
            $needOrderJoin = true;
        }
        // Order from
        if(isset($filters['order_time_to']) && !empty($filters['order_time_to'])) {
            if($filters['order_time_to'] > intval($filters['order_time_from'])) {
                $condition[] = "ot.order_time<=".$filters['order_time_to'];
            }
            // Order time to less than from, then ignore this condition
            $needOrderJoin = true;
        }
        // Paid from
        if(isset($filters['paid_from']) && !empty($filters['paid_from'])) {
            $condition[] = "ot.paid>=".$filters['paid_from'];
            $needOrderJoin = true;
        }
        // Paid to
        if(isset($filters['paid_to']) && !empty($filters['paid_to'])) {
            if($filters['paid_to'] > intval($filters['paid_from'])) {
                $condition[] = "ot.paid<=".$filters['paid_to'];
            }
            // Order time to less than from, then ignore this condition
            $needOrderJoin = true;
        }
        // Paid to
        if(isset($filters['order_within_month']) && !empty($filters['order_within_month'])) {
            $condition[] = "ot.".$orderPrefix."created_at>=(NOW() - INTERVAL ".$filters['order_within_month']." MONTH)";
            $needOrderJoin = true;
        }
        // Join orders table sql
        $joinSql = "";
        if($needOrderJoin) {
            $joinSql .= "LEFT JOIN (SELECT ".$orderPrefix."user_id,COUNT(".$orderPrefix."user_id) AS order_time,SUM(".$orderPrefix."total) AS paid FROM ".$orderTable." GROUP BY ".$orderPrefix."user_id) ot ".
                "ON ot.".$orderPrefix."user_id=u.".$this->_primaryKey;
        }

        // Sorting
        // Default sort
        $order = "u." . $this->_primaryKey . " DESC";
        if (!empty($filters['sort'])) {
            $orderString = "";
            foreach ($filters['sort'] as $field => $type) {
                if ($this->_entity->hasField($field)) {
                    $orderString .= "u." . $this->_fieldPrefix . $field . " " . $type . ",";
                }
            }

            if (!empty($orderString)) {
                $order = trim($orderString, ",");
            }
        }

        $where = "";
        if(!empty($condition)) {
            $where = " WHERE " . VSString::implode(" AND ", $condition);
        }

        $sql .= $joinSql.$where. " ORDER BY " . $order;
        // echo $sql;exit();
        if (empty($filters['limit'])) {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        } else {
            $pageSize = $filters['limit'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $pageSize);
        $users = $this->parseEntities($data);

        return $users;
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
            throw new VSException("There is no user or user with specified email is inactive",'user_no_email');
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
            $user = $this->getByEmail($data['email']);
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
