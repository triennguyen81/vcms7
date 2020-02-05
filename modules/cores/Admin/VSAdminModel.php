<?php
/**
 * Class VSAdminModel
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2.2
 * @since VCMS 7.0, Admin 1.0
 */

require_once 'Trait/VSModel.php';

class VSAdminModel extends VSAdmin
{
    protected $_tableGroup  = TABLE_PREFIX . 'groups';
    protected $_prefixGroup = 'groups_';

    protected $_tableRole  = TABLE_PREFIX . 'roles';
    protected $_prefixRole = 'roles_';

    public $modelPermission;
    public $modelGroup;
    public $modelLogin;

    public $admin;

    use VSAdminModelTrait;

    /**
     * Count number of admin by specified keyword.
     * @param  string $keyword
     * @return integer
     */
    public function countByKeyword($keyword = '')
    {
        return $this->count($this->_fieldPrefix . 'first_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
        OR ' . $this->_fieldPrefix . 'last_name LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
        OR ' . $this->_fieldPrefix . 'email LIKE(' . $this->doQuote('%' . $keyword . '%') . ')');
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

    public function getSamePermission($path = '')
    {
        $sql = 'SELECT a.* FROM ' . $this->_tableName . ' a ' .
        'WHERE a.' . $this->_fieldPrefix . 'id IN (SELECT ag.' . $this->_prefixAdminGroup . 'admin_id FROM ' . $this->_tableAdminGroup . ' ag ' .
        'LEFT JOIN ' . $this->_tableGroupPermission . ' gp ON gp.' . $this->_groupPermissionPrefix . 'groups_id=ag.' . $this->_prefixAdminGroup . 'groups_id ' .
        'LEFT JOIN ' . $this->_permissionTable . ' p on p.' . $this->_permissionPrefix . 'id=gp.' . $this->_groupPermissionPrefix . 'permissions_id ' .
        'WHERE p.' . $this->_permissionPrefix . 'path=' . $this->doQuote($path) . ')';

        $data   = $this->query($sql);
        $admins = [];
        foreach ($data as $adminData) {
            $item                         = $this->parseEntity($adminData);
            $this->_items[$item->getId()] = $item;
            $admins[$item->getId()]       = $item;
        }

        return $admins;
    }

    public function getListUserByGroup()
    {
        $sql = 'SELECT a.* , g.*  FROM ' . $this->_tableName . ' a ' .
        'INNER JOIN ' . $this->_tableAdminGroup . ' ag ON a.' . $this->_fieldPrefix . 'id=ag.' . $this->_prefixAdminGroup . 'admin_id ' .
        'INNER JOIN ' . $this->_tableGroup . ' g ON g.' . $this->_groupPrefix . 'id=ag.' . $this->_prefixAdminGroup . 'groups_id';

        $data = $this->query($sql);
        return $data;
    }

    public function logout()
    {
        $adminId = VSCookie::get('admin_id');
        if (empty($adminId)) {
            VSSession::get('admin_id');
        }

        // Remove session
        VSSession::forget('admin_id');
        VSSession::forget('admin_login_token');
        VSSession::forget('admin_profile');
        // Remove cookies
        VSCookie::destroy('admin_id');
        VSCookie::destroy('admin_login_token');
        VSCookie::destroy('admin_profile');

        $this->modelLogin->removeLogin($adminId);
    }

    /**
     * Create admin session.
     * @param  integer $adminId
     * @return boolean
     */
    private function __createSession(VSAdminEntity $admin, $remember = false)
    {
        // Generate admin token
        $token  = VSString::randomText();
        $result = $this->modelLogin->addLogin($admin->getId(), $token);

        if (true !== $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình ghi nhận thông tin đăng nhập', 'admin_login_add_login_error');
        }

        $this->__updateLastLogin($admin->getId());

        if (false === $remember) {
            VSSession::set('admin_id', $admin->getId());
            VSSession::set('admin_login_token', $token);
            VSCookie::destroy('admin_login_remember');

            return true;
        }

        VSCookie::set('admin_id', $admin->getId(), 60 * 24 * 30); // One month
        VSCookie::set('admin_login_token', $token, 60 * 24 * 30); // One month
        VSCookie::set('admin_login_remember', true, 60 * 24 * 30); // One month

        return true;
    }

    /**
     * Get an admin by REST id.
     * @param  integer $restId
     * @return VSAdminEntity
     */
    private function __getByRestId($restId = 0)
    {
        $data = $this->first([], array(
            $this->_fieldPrefix . 'rest_id' => $restId,
        ));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity($data);
    }

    /**
     * Create a REST account from authorized REST account.
     * @param  array  $data
     * @return VSAdminEntity
     */
    private function __createRestAccount($data = [])
    {
        if (empty($data['email']) || empty($data['id'])) {
            return false;
        }

        $admin = $this->getByEmail($data['email']);

        if (false === $admin) {
            // Creating account from REST
            $adminId = $this->add(array(
                'email'                 => $data['email'],
                'password'              => '@vs' . VSString::randomText(64) . '!?',
                'first_name'            => $data['firstName'],
                'last_name'             => $data['last_name'],
                'avatar'                => $data['avatar'],
                'language_id'           => $data['languageId'],
                'phone'                 => $data['phone'],
                'address'               => $data['address'],
                'rest_id'               => $data['id'],
                'status'                => 1,
                'force_change_password' => 0,
            ));

            $admin = $this->getItem($adminId);
        } else {
            $this->updateField($admin->getId(), 'rest_id', $data['id']);
        }

        return $admin;
    }

    /**
     * Login admin.
     * @param  string $email
     * @param  string $password - Raw input password. Not encrypted.
     * @return mixed - Boolean if root login, otherwise instance of VSAdminEntity
     * @throws VSException
     */
    public function login($email, $password, $remember = false)
    {
        // Root login
        $dataRoot = VSAuth::getInstance()->checkRoot($email, $password);
        if ($dataRoot !== false && $this->_entity->hasField('rest_id')) {
            // Check if account existed
            $admin = $this->__getByRestId($dataRoot['id']);
            if (false === $admin) {
                // Creating it if not existed
                $admin = $this->__createRestAccount($dataRoot);
            }

            if (false !== $admin) {
                $this->__createSession($admin, $remember);
                return true;
            }
        }

        // Admin login
        $admin = $this->getByEmail($email);
        if (empty($admin)) {
            throw new VSException('Tài khoản với email mà bạn cung cấp không tồn tại!', 'admin_email_not_exist');
        }

        if (empty($admin->getStatus())) {
            throw new VSException('Tài này đã bị khóa, bạn vui lòng liên hệ với quản trị viên!', 'admin_is_blocked');
        }

        // Failed login tracking
        $$modelFailedLogin = VSModel::load($this, 'VSFailedLoginModel');
        $lastFailedLogin  = $$modelFailedLogin->getLast($admin->getId());
        if (false !== $lastFailedLogin) {
            $lockUntil   = strtotime($lastFailedLogin->getLockUntil());
            $currentTime = time();
            // Check if this account is locked
            if ($lockUntil > $currentTime) {
                // Add more failed login
                $$modelFailedLogin->save($admin->getId(), $lockUntil);
                $timeLeft = ceil(($lockUntil - $currentTime) / 60); // in minute
                throw new VSException(
                    'Tài khoản của bạn đang bị khoá. Vui lòng thử lại trong vòng %d phút',
                    'admin_locked', $timeLeft
                );
            }
        }
        // Add failed login if input password is wrong
        if (!VSPassword::verify($password, $admin->getPassword())) {
            $$modelFailedLogin->save($admin->getId());
            throw new VSException('Mật khẩu không đúng. Vui lòng thử lại!', 'admin_password_incorrect');
        }

        $this->__createSession($admin, $remember);
        $$modelFailedLogin->removeByAdminId($admin->getId());

        return $admin;
    }

    private function __updateLastLogin($adminId = 0)
    {
        if (empty($adminId)) {
            return;
        }

        $this->update(
            [$this->_fieldPrefix . 'last_login' => date('Y-m-d H:i:s')],
            [$this->_primaryKey => intval($adminId)]
        );
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];
        if (!empty($filters['nameprefix'])) {
            $conditions[] = $this->_fieldPrefix . 'first_name LIKE ' . $this->doQuote($filters['nameprefix'] . '%');
        }

        $isSearch = false;
        if (!empty($filters['first_name'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'first_name)
                AGAINST(' . $this->doQuote($filters['first_name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($filters['last_name'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'last_name)
                AGAINST(' . $this->doQuote($filters['last_name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($filters['email'])) {
            $conditions[] = $this->_fieldPrefix . 'email LIKE ' . $this->doQuote('%' . $filters['email'] . '%');
            $isSearch     = true;
        }

        if (!empty($filters['phone'])) {
            $conditions[] = $this->_fieldPrefix . 'phone LIKE ' . $this->doQuote('%' . $filters['phone'] . '%');
            $isSearch     = true;
        }

        if (isset($filters['active']) && $filters['active'] === true) {
            $conditions[] = $this->_fieldPrefix . 'status = 1';
        }

        if (false !== VS_REST_URL && !$this->admin->isRoot() && !$this->admin->hasPermission('full')) {
            $conditions[] = $this->_fieldPrefix . 'rest_id = 0';
        }

        $paging = true;
        if (isset($filters['paging']) && false === $filters['paging']) {
            $paging = false;
        }

        $limit = 30;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        // Default order
        $order = '';
        if (false === $isSearch) {
            $order = ' ORDER BY ' . $this->_fieldPrefix . 'first_name, ' . $this->_fieldPrefix . 'last_name';
            if (!empty($filters['sort'])) {
                $order = ' ' . $this->_buildSortQuery($filters['sort']);
            }
        }

        $sql .= $order;

        if (false === $paging) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        }

        $admins = $this->parseEntities($data);

        return $admins;
    }

    /**
     * Overwrite method of parent.
     * @param  integer $itemId - Admin id.
     * @param  boolean $reload - Reload from database.
     * @return VSAdminEntity
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $admin = parent::getItem($itemId);
        // Loading profile
        if(VSSetting::s('admin_enable_profile', 0)
        && VSModule::checkInstall('Profile'))
        {
            $modelProfile = VSModel::load('Profile');
            $modelProfile->loadByAdmin($admin);
        }

        if (!VSModule::checkInstall('Permission')) {
            return $admin;
        }

        $sql = 'SELECT g.* FROM ' . $this->_tableAdminGroup . ' ag
            LEFT JOIN ' . $this->_tableGroup . ' g
                ON g.' . $this->_prefixGroup . 'id = ag.' . $this->_prefixAdminGroup . 'group_id
            WHERE ag.' . $this->_prefixAdminGroup . 'admin_id = ' . $itemId;
        $dataGroup = $this->query($sql);
        foreach ($dataGroup as $data) {
            $group = $this->modelGroup->parseEntity($data);
            $admin->addGroup($group);
        }

        $sql = 'SELECT r.* FROM ' . $this->_tableAdminRole . ' ar
            LEFT JOIN ' . $this->_tableRole . ' r
            ON r.' . $this->_prefixRole . 'id = ar.' . $this->_prefixAdminRole . 'id
            WHERE ar.' . $this->_prefixAdminRole . 'admin_id  =' . $itemId;
        $dataRole = $this->query($sql);
        foreach ($dataRole as $data) {
            $role = $this->modelRole->parseEntity($data);
            $admin->addRole($role);
        }

        return $admin;
    }

    /**
     * Check if an admin existed by email.
     * @param  string $email
     * @param  integer $ignoreId - Id to ignore checking.
     * @param  string $status [description]
     * @return [type]         [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function existEmail($email = '', $ignoreId = 0, $status = '')
    {
        // Make empty email is existed.
        if (empty($email)) {
            return true;
        }

        $where = $this->_fieldPrefix . 'email=' . $this->doQuote($email);
        if (!empty($ignoreId)) {
            $where .= ' AND ' . $this->_primaryKey . '<>' . intval($ignoreId);
        }

        if ($status != '') {
            $where .= ' AND ' . $this->_fieldPrefix . 'status=' . intval($status);
        }

        $result = $this->count($where);

        if ($result < 1) {
            return false;
        }

        return true;
    }

    /**
     * Override method of parent.
     * @param  array $data
     */
    public function add($data = [])
    {
        $item = $this->getByEmail($data['email']);
        if ($item instanceof VSAdminEntity) {
            throw new VSException('Admin với email mà bạn nhập đã tồn tại!', 'admin_exist_error');
        }

        // Encrypt password
        $data['password'] = VSPassword::hash($data['password']);
        $adminId          = parent::add($data);

        if(VSSetting::s('admin_enable_profile', 0)
        && VSModule::checkInstall('Profile')) {
            $modelProfile = VSModel::load('Profile');
            $data['profile']['admin_id'] = $adminId;
            $modelProfile->add($data['profile']);
        }

        if (!VSModule::checkInstall('Permission')) {
            return $adminId;
        }

        if (!empty($data['group_ids'])) {
            $this->__addGroups($adminId, $data['group_ids']);
        }

        if (!empty($data['role_ids'])) {
            $this->__addRoles($adminId, $data['role_ids']);
        }

        return $adminId;
    }

    public function deleteAdmin($id = 0)
    {
        $id = intval($id);
        // Starting transaction
        $this->start();
        if (!$this->delete($id)) {
            throw new VSException('Có lỗi xảy ra trong quá trình xoá dữ liệu Admin', 'admin_delete_error');
        }

        if (!VSModule::checkInstall('Permission')) {
            $this->end();
            return true;
        }

        $this->__cleanGroups($id);

        $this->end();
        return true;
    }

    private function __addRoles($adminId = 0, $roleIds = [])
    {
        if (count($roleIds) < 1) {
            return;
        }
        // Do nothing if no group ids

        $sql    = 'INSERT INTO ' . $this->_tableAdminRole . ' (' . $this->_prefixAdminRole . 'admin_id,' . $this->_prefixAdminRole . 'role_id) VALUES ';
        $values = [];
        foreach ($roleIds as $roleId) {
            if (empty($roleId)) {
                continue;
            }

            $sql .= '(?,?),';
            $values[] = $adminId;
            $values[] = intval($roleId);
        }

        if (empty($values)) {
            return;
        }

        $sql    = rtrim($sql, ',');
        $result = $this->query($sql, $values);
        if (!$result) {
            throw new VSException('Có lỗi xảy ra trong quá trình thêm nhóm quyền cho Admin', 'admin_insert_role_error');
        }
    }

    private function __addGroups($adminId = 0, $groupIds = [])
    {
        // Do nothing if no group ids
        if (empty($adminId) || count($groupIds) < 1) {
            return;
        }

        $sql = 'INSERT INTO ' . $this->_tableAdminGroup . '
            (' . $this->_prefixAdminGroup . 'admin_id,' . $this->_prefixAdminGroup . 'group_id) VALUES ';

        $values = [];
        foreach ($groupIds as $groupId) {
            $sql .= '(?,?),';
            $values[] = intval($adminId);
            $values[] = intval($groupId);
        }

        $sql    = rtrim($sql, ',');
        $result = $this->query($sql, $values);
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình thêm Admin vào nhóm', 'admin_insert_group_error');
        }
    }

    private function __cleanGroups($adminId = 0)
    {
        $adminId = intval($adminId);
        // First deleting all admin & group relationship
        $sqlDelete = 'DELETE FROM ' . $this->_tableAdminGroup . ' WHERE ' . $this->_prefixAdminGroup . 'admin_id=?';

        $this->query($sqlDelete, [$adminId]);
    }

    private function __cleanRoles($adminId = 0)
    {
        $adminId = intval($adminId);
        // First deleting all admin & group relationship
        $sqlDelete = 'DELETE FROM ' . TABLE_PREFIX . 'admin_roles WHERE admin_roles_admin_id=?';
        $this->query($sqlDelete, [$adminId]);
    }

    /**
     * Get list of admin by array of ids.
     * @param  array  $ids - Array of ids to get admin
     * @return array      - array of VSAdminEntity
     * @author BabyWolf (Tony Nguyen)
     */
    public function getAdmins($ids = [])
    {
        if (empty($ids)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_fieldPrefix . 'id IN (' . implode(',', $ids) . ')';
        $data = $this->query($sql);

        $admins = $this->parseEntities($data);

        $rootData = array(
            'admin_id'         => 0,
            'admin_first_name' => 'Root',
            'admin_last_name'  => 'Viet Solution',
            'admin_email'      => 'root@vietsol.net',
        );
        $root                         = $this->parseEntity($rootData);
        $admins[$root->getId()]       = $root;
        $this->_items[$root->getId()] = $root;

        return $admins;
    }

    /**
     * Edit an admin. Override method of parent.
     * @param  integer $id
     * @param  array   $data
     * @return VSAdminEntity
     */
    public function edit($id = 0, $data = [], $options = [])
    {
        $id = intval($id);
        if ($this->existEmail($data['email'], $id)) {
            throw new VSException('Địa chỉ email mà bạn thay đổi trùng với một Admin khác đã tồn tại', 'admin_update_duplicate_email');
        }

        if (!empty($data['password'])) {
            $data['password'] = VSPassword::hash($data['password']);
        }

        $admin = parent::edit($id, $data, $options);

        if(VSSetting::s('admin_enable_profile', 0)
        && VSModule::checkInstall('Profile')) {
            $modelProfile = VSModel::load('Profile');

            $dataProfile = VSArray::merge($data, $data['profile']);
            $dataProfile['admin_id'] = $admin->getId();
            $dataProfile['creator_id'] = $admin->getId();
            if(null === $admin->profile()) $modelProfile->add($dataProfile);
            else $modelProfile->edit($admin->profile()->getId(), $dataProfile);
        }

        if (!VSModule::checkInstall('Permission')) {
            return true;
        }

        if (isset($data['group_ids'])) {
            $this->__cleanGroups($id);
            $this->__addGroups($id, $data['group_ids']);
        }

        if (isset($data['role_ids'])) {
            $this->__cleanRoles($id);
            $this->__addRoles($id, $data['role_ids']);
        }

        return true;
    }

    public function changePassword($data = [])
    {
        if (empty($data['email'])) {
            throw new VSException('Không xác định được email để phụ hồi mật khẩu', 'admin_change_password_email_empty');
        }

        $admin = $this->getByEmail($data['email']);
        if ($admin === false) {
            throw new VSException('Không tìm thấy tài khoản với email được cung cấp', 'admin_account_not_exist');
        }

        parent::edit($admin->getId(), array(
            'password' => VSPassword::hash($data['password']),
        ));

        $modelPasswordReset = VSModel::load($this, 'VSPasswordResetModel');
        $modelPasswordReset->removePasswordReset($data['email']);

        return true;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->modelLogin = VSModel::load($this, 'Login');
        $this->admin      = VSAdmin::getAuthenticated();

        if (VSModule::checkInstall('Permission')) {
            $this->modelPermission = VSModel::load('Permission');
            $this->modelGroup      = VSModel::load($this->modelPermission, 'Group');
            $this->modelRole       = VSModel::load($this->modelPermission, 'Role');
        }
    }
}
