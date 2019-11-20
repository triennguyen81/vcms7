<?php
/**
 * Class VSUserModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Exception' . DS . 'VSUnauthenticatedUserException' . PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSUserType' . PHP_EXT;

class VSUserModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'users';
    protected $_primaryKey  = 'users_id';
    protected $_fieldPrefix = 'users_';

    protected $_tableGroup  = TABLE_PREFIX . 'users_groups';
    protected $_groupPrefix = 'users_groups_';
    protected $users        = [];
    
    protected $_tableAddress  = TABLE_PREFIX . 'users_address';
    protected $_addressPrefix = 'users_address_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        $condition = $this->_fieldPrefix . 'first_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
        OR ' . $this->_fieldPrefix . 'last_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
        OR ' . $this->_fieldPrefix . 'email LIKE(' . $this->doQuote('%' . $keyword . '%') . ')';

        if (!empty($ignoreIds)) {
            $condition = '(' . $condition . ') AND ' . $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        $sql  = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . $condition . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Custom getByIds for user default sorting.
     * @param  array   $ids
     * @param  integer $pageSize
     * @return array - List of VSUserEntity.
     */
    public function getByIds($ids = [], $pageSize = 0)
    {
        $ids = VSArray::parseInt($ids);
        if (empty($ids)) {
            return [];
        }

        $sql = 'SELECT u.* FROM ' . $this->_tableName . ' u ' .
        ' WHERE ' . $this->_fieldPrefix . 'id in(' . VSString::implode(',', $ids) . ')' .
        ' ORDER BY ' . $this->_fieldPrefix . 'first_name,' . $this->_fieldPrefix . 'last_name';
        $data  = $this->query($sql);
        $users = $this->parseEntities($data);
        return $users;
    }

    /**
     * Add an user. Override method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = [])
    {
        $this->start();
        $userId = parent::add($data);

        if (!empty($data['user_groups'])) {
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
    public function removeGroups($userId = 0, $groupIds = [])
    {
        if (empty($groupIds)) {
            return;
        }

        $sql = 'DELETE FROM ' . $this->_tableGroup .
        ' WHERE ' . $this->_groupPrefix . 'user_id = ?' .
        ' AND ' . $this->_groupPrefix . 'group_id IN (' . VSString::implode(',', VSArray::parseInt( $groupIds)) . ')';

        $result = $this->query($sql, [$userId]);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - There was an error while removing user from groups');
        }

        return true;
    }

    /**
     * Add groups to a users.
     * @param  integer $userId   - User id.
     * @param  array   $groupIds - List of groups' id.
     * @return boolean
     */
    public function addGroups($userId = 0, $groupIds = [])
    {
        if (empty(VSSetting::s('user_use_group', 0)) || empty($groupIds)) {
            return;
        }

        if (empty($userId)) {
            $this->back();
            throw new VSException(__METHOD__ . ' - User id is empty');
        }

        // Start building mass insert query
        $data = array(
            $this->_groupPrefix . 'user_id' => $userId,
        );

        $arrValues = $arrBind = [];
        foreach ($groupIds as $id) {
            $data[$this->_groupPrefix . 'group_id'] = $id;

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableGroup . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            throw new VSException(__METHOD__ . ' - Add groups to user error');
        }

        return true;
    }

    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
    }

    /**
     * Get list of users by their group id.
     * @param  integer $groupId
     * @return array           - List of VSUserEntity
     */
    public function getByGroupId($groupId = 0)
    {
        $groupId = intval($groupId);
        if (empty($groupId)) {
            return [];
        }

        $sql = 'SELECT u.* FROM ' . $this->_tableName . ' u
            RIGHT JOIN ' . $this->_tableGroup . ' ug
                ON ug.' . $this->_groupPrefix . 'user_id = u.' . $this->_primaryKey . '
            WHERE ug.' . $this->_groupPrefix . 'group_id = ' . $groupId;

        $data = $this->query($sql);
        if (empty($data)) {
            return [];
        }

        $users = $this->parseEntities($data);

        return $users;
    }

    public function getAll($filters = [])
    {
        $select = 'u.*';
        /**
         * Build condition
         */
        $condition = [];
        // First name and last name
        if (!empty($filters['search'])) {
            $condition[] = 'MATCH(u.' . $this->_fieldPrefix . 'first_name, u.' . $this->_fieldPrefix . 'last_name)
                AGAINST(' . $this->doQuote($filters['search']) . ' IN NATURAL LANGUAGE MODE)';
        }

        // Address fulltext search
        if (!empty($filters['address'])) {
            $condition[] = 'MATCH(u.' . $this->_fieldPrefix . 'address) ' .
            'AGAINST(' . $this->doQuote($filters['address']) . ' IN NATURAL LANGUAGE MODE)';
        }
        // Other info
        if (!empty($filters['email'])) {
            $condition[] = 'u.' . $this->_fieldPrefix . 'email=' . $this->doQuote($filters['email']);
        }
        if (!empty($filters['phone'])) {
            $condition[] = 'u.' . $this->_fieldPrefix . 'phone=' . $this->doQuote($filters['phone']);
        }
        if (!empty($filters['gender'])) {
            $condition[] = 'u.' . $this->_fieldPrefix . 'gender=' . $this->doQuote($filters['gender']);
        }
        // Ignore ids
        if (!empty($filters['ignore_ids'])) {
            $condition[] = 'u.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
        }
        // From date filter
        $this->__buildTimeCondition($condition, $filters, array(
            'prefix'   => 'from',
            'field'    => 'u.' . $this->_fieldPrefix . 'birthday',
            'operator' => '>=',
        ));

        // To date filter
        $this->__buildTimeCondition($condition, $filters, array(
            'prefix'   => 'to',
            'field'    => 'u.' . $this->_fieldPrefix . 'birthday',
            'operator' => '<=',
        ));

        // Order filters
        $orderTable  = TABLE_PREFIX . 'orders';
        $orderPrefix = 'orders_';
        // Join flag
        $needOrderJoin = empty($filters['all']) ? false : true;
        // Order from
        if (!empty($filters['order_time_from'])) {
            $condition[]   = 'ot.order_time>=' . intval($filters['order_time_from']);
            $needOrderJoin = true;
        }
        // Order to
        if (!empty($filters['order_time_to'])
            && intval($filters['order_time_to']) > intval($filters['order_time_from'])) {
            $condition[]   = 'ot.order_time<=' . intval($filters['order_time_to']);
            $needOrderJoin = true;
        }
        // Paid from
        if (!empty($filters['paid_from'])) {
            $condition[]   = 'ot.total_paid>=' . intval($filters['paid_from']);
            $needOrderJoin = true;
        }
        // Paid to
        if (!empty($filters['paid_to'])
            && intval($filters['paid_to']) > intval($filters['paid_from'])) {
            $condition[]   = 'ot.total_paid<=' . intval($filters['paid_to']);
            $needOrderJoin = true;
        }

        if (!empty($filters['within_month'])) {
            $condition[]   = $alias . $orderPrefix . 'created_at>=(NOW() - INTERVAL ' . $filters['within_month'] . ' MONTH)';
            $needOrderJoin = true;
        } else {
            if (!empty($filters['date_from'])) {
                $dateFrom      = VSDateTime::createFromFormat('d/m/Y', $filters['date_from']);
                $condition[]   = $alias . $orderPrefix . 'created_at>=' . $this->doQuote($dateFrom->format('Y-m-d H:i:s'));
                $needOrderJoin = true;
            } else {
                $dateFrom = VSDateTime::create();
            }

            if (!empty($filters['date_to'])) {
                $dateTo = VSDateTime::createFromFormat('d/m/Y', $filters['date_to']);
                if ($dateFrom->isEarlier($dateTo)) {
                    $condition[]   = $alias . $orderPrefix . 'created_at<=' . $this->doQuote($dateTo->format('Y-m-d H:i:s'));
                    $needOrderJoin = true;
                }
            }
        }

        // Join orders table sql
        $joinSql = '';
        if ($needOrderJoin) {
            $joinSql .= ' LEFT JOIN (SELECT ' . $orderPrefix . 'created_at,' . $orderPrefix . 'user_id,COUNT(' . $orderPrefix . 'user_id) AS order_time,SUM(' . $orderPrefix . 'total) AS total_paid FROM ' . $orderTable . ' GROUP BY ' . $orderPrefix . 'user_id) ot ' .
            'ON ot.' . $orderPrefix . 'user_id=u.' . $this->_primaryKey;
        }

        // Coin join
        $needCoinLogJoin = null;
        if (VSModule::checkInstall('Coin')) {
            $coinTable    = TABLE_PREFIX . 'coins';
            $coinPrefix   = 'coins_';
            $needCoinJoin = empty($filters['all']) ? false : true;
            if (!empty($filters['current_coin_from'])) {
                $condition[]  = 'c.' . $coinPrefix . 'amount>=' . intval($filters['current_coin_from']);
                $needCoinJoin = true;
            }
            if (!empty($filters['current_coin_to'])
                && intval($filters['current_coin_from']) < intval($filters['current_coin_to'])) {
                $condition[]  = 'c.' . $coinPrefix . 'amount<=' . intval($filters['current_coin_to']);
                $needCoinJoin = true;
            }
            if ($needCoinJoin) {
                $joinSql .= ' LEFT JOIN ' . $coinTable . ' c ' .
                'ON c.' . $coinPrefix . 'user_id=u.' . $this->_primaryKey;
            }

            // Coin logs join
            $coinLogTable    = TABLE_PREFIX . 'coin_logs';
            $coinLogPrefix   = 'coin_logs_';
            $needCoinLogJoin = empty($filters['all']) ? false : true;
            if (!empty($filters['coin_earned_from'])) {
                $condition[]     = 'cl.coin_earned>=' . intval($filters['coin_earned_from']);
                $needCoinLogJoin = true;
            }
            if (!empty($filters['coin_earned_to'])
                && intval($filters['coin_earned_from']) < intval($filters['coin_earned_to'])) {
                $condition[]     = 'cl.coin_earned<=' . intval($filters['coin_earned_to']);
                $needCoinLogJoin = true;
            }
            if ($needCoinLogJoin) {
                $joinSql .= ' LEFT JOIN (SELECT ' . $coinLogPrefix . 'created_at,' . $coinLogPrefix . 'user_id,SUM(' . $coinLogPrefix . 'income) AS coin_earned FROM ' . $coinLogTable . ' GROUP BY ' . $coinLogPrefix . 'user_id) as cl ' .
                'ON cl.' . $coinLogPrefix . 'user_id=u.' . $this->_primaryKey;
            }

            if (!empty($filters['all'])) {
                $select .= ',cl.*';
            }

        }

        // Time range
        $alias = '';
        if ($needOrderJoin) {
            $alias = 'ot.';
        } elseif ($needCoinLogJoin) {
            $alias = 'cl.';
        }

        // Sorting
        // Default sort
        $order = 'u.' . $this->_primaryKey . ' DESC';
        if (!empty($filters['sort'])) {
            $orderString = '';
            foreach ($filters['sort'] as $field => $type) {
                if ($this->_entity->hasField($field)) {
                    $orderString .= 'u.' . $this->_fieldPrefix . $field . ' ' . $type . ',';
                }
            }

            if (!empty($orderString)) {
                $order = trim($orderString, ',');
            }
        }

        $where = '';
        if (!empty($condition)) {
            $where = ' WHERE ' . VSString::implode(' AND ', $condition);
        }

        if (!empty($filters['all'])) {
            $select .= ',ot.*';
        }

        $sql = 'SELECT ' . $select . ' FROM ' . $this->_tableName . ' u ';
        $sql .= $joinSql . $where . ' ORDER BY ' . $order;

        if (empty($filters['unlimit'])) {
            if (empty($filters['limit'])) {
                $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
            } else {
                $pageSize = $filters['limit'];
            }

            $paging = false;
            if (!empty($filters['paging'])) {
                $paging = $filters['paging'];
            }

            $data  = $this->getPagingByCustomSQL($sql, $pageSize, $paging);
            $users = $this->parseEntities($data);

            return $users;
        }

        $data = $this->query($sql);
        // $data = $this->parseEntities($data);
        return $data;
    }

    private function __buildTimeCondition(&$condition, $filters, $rules = [])
    {
        if (empty($filters) || empty($rules)) {
            return;
        }

        $dateArray   = ['d' => 'day', 'm' => 'month', 'Y' => 'year'];
        $format      = [];
        $mysqlFormat = [];
        $value       = [];
        foreach ($dateArray as $fm => $type) {
            $key = $rules['prefix'] . '_' . $type;
            if (!isset($filters[$key]) || empty($filters[$key])) {
                continue;
            }

            $format[]      = $fm;
            $mysqlFormat[] = $fm;
            $value[]       = $filters[$key];
        }

        if (empty($format) || empty($value)) {
            return;
        }

        $mysqlFormat = array_reverse($mysqlFormat);
        $date        = VSDateTime::createFromFormat(VSString::implode('/', $format), VSString::implode('/', $value));
        $condition[] = 'DATE_FORMAT(' . $rules['field'] . ',' . $this->doQuote(VSString::implode('-', $mysqlFormat, '%%%s')) . ')' . $rules['operator'] . $this->doQuote($date->format(VSString::implode('-', $mysqlFormat)));
    }

    public function checkExistEmail($email = '', $except = '')
    {
        if (empty($email)) {
            return 0;
        }

        $where = $this->_fieldPrefix . 'email = ' . $this->doQuote($email);

        if (!empty($except)) {
            $where .= ' AND ' . $this->_fieldPrefix . 'email <> ' . $this->doQuote($except);
        }

        return $this->count($where);
    }

    public function getByEmail($email, $isActive = false)
    {
        if (empty(trim($email))) {
            return null;
        }

        $where = [$this->_fieldPrefix . 'email' => $email];

        if ($isActive) {
            $where = VSArray::merge($where, [$this->_fieldPrefix . 'status' => 1]);
        }

        $data = $this->first([], $where);

        if (empty($data)) {
            return null;
        }

        return $this->parseEntity($data);
    }

    /**
     * Login an user.
     * @param  array  $data - Input login data.
     */
    public function login($data = [])
    {
        // Get user by email
        //ddd($data);
        $user = $this->getByEmail($data['email']);
        if (null === $user) {
            throw new VSException(
                'Chưa có thành viên nào được đăng ký bằng email này.',
                'user_login_error_email_not_exist'
            );
        }
        //echo "<pre>";print_r($data);echo"</pre>";exit();
        if (!$user->getStatus()) {
            throw new VSException(
                'Tài khoản của bạn đang bị vô hiệu hóa, vui lòng liên hệ với quản trị website để kích hoạt lại.',
                'user_login_account_disable'
            );
        }

        if (!VSPassword::verify($data['password'], $user->getPassword())) {
            throw new VSException(
                'Mật khẩu không đúng. Vui lòng thử lại!',
                'user_login_wrong_password'
            );
        }
        $remember = false;
        if (!empty($data['remember'])) {
            $remember = true;
        }
        $this->createLoggedInSession($user->getId(),$remember);

        return $user;
    }

    public function createLoggedInSession($userId = 0, $remember=false)
    {
        if (empty($userId)) {
            throw new VSException('Không xác định được id tài khoản', 'user_id_empty');
        }

        if (false === $remember) {
            VSUser::saveSession('users_id', $userId);
            VSCookie::destroy('users_login_remember');

            return true;
        }

        VSCookie::set('users_id', $userId, 60 * 24 * 30); // One month
        VSCookie::set('users_login_remember', true, 60 * 24 * 30); // One month
        //echo ($userId = VSCookie::get($this->_primaryKey));exit;
        return true;
    }

    public function getLoggedIn()
    {
        $userId = VSUser::getSession('users_id');

        if (empty($userId)) {
            $userId = VSCookie::get($this->_primaryKey);
        }

        if (empty($userId)) {
            return null;
        }

        try {
            return $this->getItem($userId);
        } catch (VSException $e) {
            $this->removeLoggedIn();
            return null;
        }
    }

    public function removeLoggedIn()
    {
        VSUser::destroySession();
        VSCookie::destroy('users_id');
        VSCookie::destroy('users_login_remember');
    }
    

}
