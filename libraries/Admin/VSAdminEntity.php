<?php
/**
 * Class VSAdminEntity
 * @category Library
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 */
class VSAdminEntity extends VSEntity
{
    private $__lastLogin = null;
    /**
     * Group that entity belong to
     * @var array
     */
    private $__groups = array();
    /**
     * Roles that entity has
     * @var array
     */
    private $__roles = array();
    /**
     * Permission storage for entity
     * @var array
     */
    private $__permissions = array();

    /**
     * Store failed login entity.
     * @var array
     */
    private $__failedLogins = array();

    /**
     * Path to ignore when checking for permission
     * @var array
     */
    private $__ignorePath = array(
        'admin/login', 'admin/forgotpass', 'admin/existed', 'admin/resetpath',
        'admin/logout', 'admin/forcechangepassword',
    );

    /**
     * Get user fullname (combined of First and Last name).
     * If it's empty, return the email address.
     * @return string
     */
    public function getFullname() {
        $fullname = $this->getFirstName().' '.$this->getLastName();
        if(empty($fullname)) $fullname = $this->getEmail();

        return $fullname;
    }

    /**
     * Get last time of failed login.
     * @return VSAdminFailedLoginEntity
     */
    public function lastFailedLogin()
    {
        return end($this->__failedLogins);
    }

    /**
     * Check if admin has failed login.
     * @return boolean
     */
    public function hasFailedLogin()
    {
        return !empty($this->__failedLogins);
    }

    /**
     * Add failed login.
     * @param  VSFailedLoginEntity $failedLogin [description]
     * @return VSAdminEntity - The admin added failed login.
     */
    public function addFailedLogin(VSAdminFailedLoginEntity $failedLogin)
    {
        $this->__failedLogins[$failedLogin->getId()] = $failedLogin;
        return $this;
    }

    /**
     * Get last login information of this entity
     * @return VSAdminLastLogin - Last login time
     * @see Class included below in this file for more info.
     */
    public function lastLogin()
    {
        if(null === $this->__lastLogin) {
            $this->__lastLogin = VSAdminLastLogin::create(parent::getLastLogin());
        }

        return $this->__lastLogin;
    }

    public function __construct()
    {
    }

    /**
     * Set current mode for admin, stored in session.
     * @param  string $mode - type of mode
     */
    public function setMode($mode = '')
    {
        VSSession::set('admin_mode', $mode);
    }

    /**
     * Get administration mode of current admin.
     * @return string - current mode stored in session.
     */
    public function mode()
    {
        return VSSession::get('admin_mode');
    }

    /**
     * Store permission for permission checking.
     * @param  string $path - Path to store.
     * @param  boolean $type - Allow or not.
     */
    public function setPermission($path, $type)
    {
        if (empty($path)) {
            throw new VSException(__METHOD__ . ' - Path cannot be empty to add permission');
        }

        $this->__permissions[$path] = $type;
    }

    /**
     * Check if admin has a permission to access path or functions.
     * @param  string  $path - Path for checking.
     * @return boolean       - allow or not.
     */
    public function hasPermission($path = '')
    {
        // Root has all access
        if ($this->isRoot()) {
            return true;
        }

        // If permission module is not installed, user has all access
        if (!VSModule::checkInstall('Permission')) {
            return true;
        }

        if (in_array($path, $this->__ignorePath)) {
            return true;
        }

        // For whom has full permission
        if (isset($this->__permissions['full'])
            && $this->__permissions['full'] === true) {
            return true;
        }

        // Initalize for not defined permission type
        // If type is 'Allow', then all not define is allow, else disallow
        if (PERMISSION_TYPE == 'Allow') {
            $notDefine = true;
        } else {
            $notDefine = false;
        }

        // Start checking permission
        $pathParts    = explode('/', trim($path, '/'));
        $combinedPart = '';
        foreach ($pathParts as $part) {
            $combinedPart = trim($combinedPart . '/' . $part, '/');
            // Not set permission case
            if (!isset($this->__permissions[$combinedPart])) {
                if ($notDefine === false && !is_numeric($part)) {
                    return false;
                }

            } else {
                // Checking permission value
                if ($this->__permissions[$combinedPart] === false) {
                    return false;
                }

            }
        }

        return true;

        // // Checking detail permission
        // if(!isset($this->__permissions[$path])) return $notDefine;
        //
        // return $this->__permissions[$path];
    }

    /**
     * Check if admin is VCMS root.
     * @return boolean
     */
    public function isRoot()
    {
        if (false === VS_REST_URL) {
            return $this->getId() == 1;
        }

        return in_array($this->getRestId(),[1,55,19]);
    }

    /**
     * Check if a permission has been setup.
     * @param  string  $path - Path to check permission.
     * @return boolean
     */
    public function isPermissionSetup($path)
    {
        $moduleModel = VSModel::load('VSModuleModel');
        if (!$moduleModel->checkInstall('Permission')) {
            return true;
        }

        $permissionModel = VSModel::load('VSPermissionModel');

        return $permissionModel->checkExist($path);
    }

    public function hasRole($roleId)
    {
        $roleId = intval($roleId);

        if (isset($this->__roles[$roleId])) {
            return true;
        }

        return false;
    }

    public function belongToGroup(VSPermissionGroupEntity $group)
    {
        if (isset($this->__groups[$group->getId()])) {
            return true;
        }

        return false;
    }

    /**
     * Add role to admin.
     * @param  VSPermissionRoleEntity $role
     */
    public function addRole(VSPermissionRoleEntity $role)
    {
        $this->__roles[$role->getId()] = $role;
    }

    /**
     * Add group to admin.
     * @param  VSPermissionGroupEntity $group
     */
    public function addGroup(VSPermissionGroupEntity $group)
    {
        $this->__groups[$group->getId()] = $group;
    }
}

class VSAdminLastLogin {
    private static $__dt = null;

    public function __toString() {
        return $this->humanDiff();
    }

    public function humanDiff() {
        if(null === $this->__dt) {
            return VSLanguageBackend::getInstance()->t('admin_not_login', 'Chưa đăng nhập');
        }

        return $this->__dt->humanDiff();
    }

    public static function create($stringTime = '') {
        $instance = new self();

        if($stringTime != '0000-00-00 00:00:00') {
            $instance->__dt = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $stringTime);
        }

        return $instance;
    }
}
