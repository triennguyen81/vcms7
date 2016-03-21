<?php
/**
 * Class VSAdminModel
 */

class VSAdminModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'admin';
    protected $_primaryKey  = 'admin_id';
    protected $_email       = 'admin_email';
    protected $_password    = 'admin_password';
    protected $_status      = 'admin_status';
    protected $_fieldPrefix = 'admin_';

    private $__data = array();
    private $__moduleModel;
    private $__permissionModel;
    private $__groupModel;
    private $__loginModel;

    private $__authenticatedAdmin = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity       = VSEntity::getInstance()->load($this);
        $this->__moduleModel = VSModel::getInstance()->load('VSModuleModel');
        $this->__loginModel  = VSModel::getInstance()->load($this, 'VSAdminLoginModel');

        if ($this->__moduleModel->checkInstall('Permission')) {
            $this->__permissionModel = VSModel::getInstance()->load('VSPermissionModel');
            $this->__groupModel      = VSModel::getInstance()->load($this->__permissionModel, 'VSPermissionGroupModel');
            $this->__roleModel       = VSModel::getInstance()->load($this->__permissionModel, 'VSPermissionRoleModel');
        }
    }

    public function logout()
    {
        $adminId = VSSession::get('admin_id');

        VSSession::forget('admin_id');
        VSSession::forget('admin_login_token');

        $this->__loginModel->removeLogin($adminId);
    }

    public function getAuthenticatedAdmin()
    {
        return $this->__authenticatedAdmin;
    }

    private function __loadPermissions()
    {
        $admin   = $this->__authenticatedAdmin;
        $adminId = $admin->getId();

        $defaultType = false;
        $setType     = true;

        $permissions = $this->__permissionModel->getAll(true);
        foreach ($permissions as $permission) {
            $admin->setPermission($permission->getPath(), $defaultType);
        }

        $agPrefix = "admin_groups_";
        $gpPrefix = 'groups_permissions_';
        $pPrefix  = 'permissions_';
        $sql      = "SELECT p." . $pPrefix . "path AS path,p." . $pPrefix . "id AS id FROM " . TABLE_PREFIX . "admin_groups ag " .
            "LEFT JOIN " . TABLE_PREFIX . "groups_permissions gp ON ag." . $agPrefix . "groups_id=gp." . $gpPrefix . "groups_id " .
            "LEFT JOIN " . TABLE_PREFIX . "permissions p ON gp." . $gpPrefix . "permissions_id=p." . $pPrefix . "id " .
            "WHERE ag." . $agPrefix . "admin_id=" . $adminId . " AND p." . $pPrefix . 'status=1';
        $pData1 = $this->query($sql);
        foreach ($pData1 as $data) {
            $admin->setPermission($data['path'], $setType);
        }

        $arPrefix = "admin_roles_";
        $grPrefix = "groups_roles_";
        $sql      = "SELECT p." . $pPrefix . "path AS path,p." . $pPrefix . "id AS id FROM " . TABLE_PREFIX . "admin_roles ar " .
            "LEFT JOIN " . TABLE_PREFIX . "groups_roles gr ON gr." . $grPrefix . "roles_id=ar." . $arPrefix . "roles_id " .
            "LEFT JOIN " . TABLE_PREFIX . "groups_permissions gp ON gp." . $gpPrefix . "groups_id=gr." . $grPrefix . "groups_id " .
            "LEFT JOIN " . TABLE_PREFIX . "permissions p ON p." . $pPrefix . "id=gp." . $gpPrefix . "permissions_id " .
            "WHERE ar." . $arPrefix . "admin_id=" . $adminId . " AND p." . $pPrefix . 'status=1';
        $pData2 = $this->query($sql);
        foreach ($pData2 as $data) {
            $admin->addPermission($data['path'], $setType);
        }
    }

    private function __loadAdmin()
    {
        $adminId = intval(VSSession::get('admin_id'));

        if ($adminId == 0) {
            $adminData = array(
                'admin_id'         => $adminId,
                'admin_email'      => 'root@vietsol.net',
                'admin_first_name' => 'Root',
            );
            $this->__authenticatedAdmin = $this->getEntity($adminData);
            return;
        }

        $this->__authenticatedAdmin = $this->getItem($adminId);
        if (!$this->__moduleModel->checkInstall('Permission')) {
            return;
        }

        $this->__loadPermissions();
    }

    public function authenticate()
    {
        $adminId = VSSession::get('admin_id');
        $token   = VSSession::get('admin_login_token');

        $result = $this->__loginModel->validate($adminId, $token);
        if ($result === true) {
            $this->__loadAdmin();
        }

        return $result;
    }

    private function __createSession($adminId = 0)
    {
        $randomText = VSString::randomText();
        $this->__loginModel->addLogin($adminId, $randomText);

        VSSession::set('admin_id', $adminId);
        VSSession::set('admin_login_token', $randomText);
    }

    public function login($email, $password)
    {
        //Root login
        if (VSAuth::getInstance()->checkRoot($email, $password)) {
            $this->__createSession();
            return true;
        }

        //Admin login
        $admin = $this->getAdminByEmail($email);
        if (empty($admin)) {
            throw new VSException("Admin với email mà bạn cung cấp không tồn tại!", 'admin_email_not_exist');
        }
        if (empty($admin->getStatus())) {
            throw new VSException("Admin này đã bị khóa, bạn vui lòng liên hệ với quản trị viên!", 'admin_has_block');
        }

        $failedLoginModel = VSModel::getInstance()->load($this, 'VSAdminFailedLoginModel');
        $lastFailedLogin  = $failedLoginModel->getLast($admin->getId());
        if (!empty($lastFailedLogin)) {
            $lockUntil   = strtotime($lastFailedLogin->getLockUntil());
            $currentTime = time();
            if ($lockUntil > $currentTime) {
                // Add more failed login
                $failedLoginModel->addFailedLogin($admin->getId(), $lockUntil);
                $timeLeft = ceil(($lockUntil - $currentTime) / 60); // in minute
                throw new VSException(
                    "Tài khoản của bạn đang bị khoá. Vui lòng thử lại trong vòng %d phút",
                    'admin_locked',
                    $timeLeft
                );
            }
        }

        if (!VSPassword::verify($password, $admin->getPassword())) {
            $failedLoginModel->addFailedLogin($admin->getId());
            throw new VSException("Mật khẩu không đúng. Vui lòng thử lại!", "admin_password_incorrect");
        }

        $this->__createSession($admin->getId());
        $failedLoginModel->deleteFailedLogin($admin->getId());
        $this->__updateLastLogin($admin->getId());
    }

    private function __updateLastLogin($adminId = 0)
    {
        if (empty($adminId)) {
            return;
        }

        $this->update(
            array($this->_fieldPrefix . 'last_login' => date('Y-m-d H:i:s')),
            array($this->_primaryKey => intval($adminId))
        );
    }

    public function getAll()
    {
        $results = $this->all();
        foreach ($results as $key => $value) {
            $item                         = clone $this->_entity->init($value);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }

    public function getAdmin($id = 0)
    {
        $admin = $this->getItem($id);

        if (!$this->__moduleModel->checkInstall('Permission')) {
            return $admin;
        }

        $sql = "SELECT g.* FROM " . TABLE_PREFIX . "admin_groups ag " .
            "LEFT JOIN " . TABLE_PREFIX . "groups g " .
            "ON g.groups_id=ag.admin_groups_groups_id " .
            "WHERE ag.admin_groups_admin_id=" . $id;
        $groupData = $this->query($sql);
        foreach ($groupData as $data) {
            $group = $this->__groupModel->getEntity($data);
            $admin->addGroup($group);
        }

        $sql = "SELECT r.* FROM " . TABLE_PREFIX . "admin_roles ar " .
            "LEFT JOIN " . TABLE_PREFIX . "roles r " .
            "ON r.roles_id=ar.admin_roles_roles_id " .
            "WHERE ar.admin_roles_admin_id=" . $id;
        $roleData = $this->query($sql);
        foreach ($roleData as $data) {
            $role = $this->__roleModel->getEntity($data);
            $admin->addRole($role);
        }

        return $admin;
    }

    public function getAdminByEmail($email, $status = '')
    {
        $where = array($this->_email => $email);
        if ($status != '') {
            $where = array_merge($where, array($this->_status => $status));
        }
        $data = $this->get(array(), $where);

        if (empty($data)) {
            return false;
        }

        $admin                         = $this->getEntity(current($data));
        $this->_items[$admin->getId()] = $admin;

        return $admin;
    }

    public function existEmail($email)
    {
        $where  = $this->_email . "='" . $email . "' AND " . $this->_status . "=1";
        $result = $this->count($where);

        if ($result < 1) {
            return false;
        }

        return true;
    }

    public function checkExist($email, $id, $status = '')
    {
        $where = $this->_primaryKey . "<>" . intval($id) . " AND " . $this->_email . "='" . $email . "'";
        if ($status != '') {
            $where .= " AND " . $this->_status . "=" . intval($status);
        }

        $result = $this->count($where);

        if ($result < 1) {
            return false;
        }

        return true;
    }

    public function insertAdmin($data = array())
    {
        $item = $this->getAdminByEmail($data[$this->_email]);

        if ($item) {
            throw new VSException("Admin này đã tồn tại!", 'admin_exist_error');
        }

        $data[$this->_password] = VSPassword::hash($data[$this->_password]);
        $item                   = $this->_entity->init($data);

        // Starting transaction
        $this->start();
        $id = $this->insert($item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Admin!", 'admin_insert_error');
        }

        if (!$this->__moduleModel->checkInstall('Permission')) {
            $this->end();
            return $id;
        }

        $this->__addGroups($id, $data['group_ids']);
        $this->__addRoles($id, $data['role_ids']);

        $this->end();
        return $id;
    }

    public function deleteAdmin($id = 0)
    {
        $id = intval($id);
        // Starting transaction
        $this->start();
        if (!$this->delete($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Admin", 'admin_delete_error');
        }

        if (!$this->__moduleModel->checkInstall('Permission')) {
            unset($this->__data[$id]);
            $this->end();
            return true;
        }

        $this->__cleanGroups($id);
        unset($this->__data[$id]);
        return true;
    }

    private function __addRoles($adminId = 0, $roleIds = array())
    {
        if (count($roleIds) < 1) {
            return;
        }
        // Do nothing if no group ids

        $sql    = "INSERT INTO " . TABLE_PREFIX . "admin_roles (admin_roles_admin_id,admin_roles_roles_id) VALUES ";
        $values = array();
        foreach ($roleIds as $v) {
            $sql .= "(?,?),";
            $values[] = $adminId;
            $values[] = intval($v);
        }

        $sql    = rtrim($sql, ",");
        $result = $this->query($sql, $values);
        if (!$result) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thêm nhóm quyền cho Admin", 'admin_insert_role_error');
        }
    }

    private function __addGroups($adminId = 0, $groupIds = array())
    {
        if (count($groupIds) < 1) {
            return;
        }
        // Do nothing if no group ids

        $sql    = "INSERT INTO " . TABLE_PREFIX . "admin_groups (admin_groups_admin_id,admin_groups_groups_id) VALUES ";
        $values = array();
        foreach ($groupIds as $v) {
            $sql .= "(?,?),";
            $values[] = $adminId;
            $values[] = intval($v);
        }

        $sql    = rtrim($sql, ",");
        $result = $this->query($sql, $values);
        if (!$result) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thêm Admin vào nhóm", 'admin_insert_group_error');
        }
    }

    private function __cleanGroups($adminId = 0)
    {
        $adminId = intval($adminId);
        // First deleting all admin & group relationship
        $sqlDelete = "DELETE FROM " . TABLE_PREFIX . "admin_groups WHERE admin_groups_admin_id=?";
        $this->query($sqlDelete, array($adminId));
    }

    private function __cleanRoles($adminId = 0)
    {
        $adminId = intval($adminId);
        // First deleting all admin & group relationship
        $sqlDelete = "DELETE FROM " . TABLE_PREFIX . "admin_roles WHERE admin_roles_admin_id=?";
        $this->query($sqlDelete, array($adminId));
    }

    public function updateAdmin($id = 0, $data = array())
    {
        $id = intval($id);
        if ($this->checkExist($data['admin_email'], $id)) {
            throw new VSException("Địa chỉ email mà bạn thay đổi trùng với một Admin khác đã tồn tại", 'admin_update_duplicate_email');
        }

        $item = $this->getAdmin($id);
        if (!empty($data[$this->_password])) {
            $data[$this->_password] = VSPassword::hash($data[$this->_password]);
        } else {
            unset($data[$this->_password]);
        }
        $item = $this->_entity->init($data);
        // Starting transaction
        $this->start();
        $result = $this->update($item->getMappingData(), array($this->_primaryKey => $item->getId()));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Admin", 'admin_update_error');
        }

        if (!$this->__moduleModel->checkInstall('Permission')) {
            $this->end();
            return true;
        }

        $this->__cleanGroups($id);
        $this->__addGroups($id, $data['group_ids']);
        $this->__cleanRoles($id);
        $this->__addRoles($id, $data['role_ids']);

        $this->end();
        return true;
    }

    public function updatePassword($email, $password)
    {
        $newPassword = VSPassword::hash($password);
        $result      = $this->update(array($this->_password => $newPassword), array($this->_email => $email));

        return $result;
    }
}
