<?php
/**
 * Class VSAdminEntity
 */

class VSAdminEntity extends VSEntity
{
    private static $__instance = null;
    private $__groups          = array();
    private $__roles           = array();
    private $__permissions     = array();
    private $__ignorePath      = array(
        'admin/login', 'admin/forgotpass', 'admin/existed', 'admin/resetpath',
        'admin/logout',
    );

    public function getLastLogin()
    {
        $lastLogin = parent::getLastLogin();
        $lastLogin = VSDatetime::getHumanDiff($lastLogin);
        return $lastLogin;
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
    }

    public function setMode($mode = "")
    {
        VSSession::set('admin_mode', $mode);
    }

    public function mode()
    {
        return VSSession::get('admin_mode');
    }

    public function setPermission($path, $type)
    {
        if (empty($path)) {
            throw new VSException(__METHOD__ . " - Path cannot be empty to add permission");
        }

        $this->__permissions[$path] = $type;
    }

    public function hasPermission($path)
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

        // Initalize for not defined permission type
        // If type is 'Allow', then all not define is allow, else disallow
        if (PERMISSION_TYPE == 'Allow') {
            $notDefine = true;
        } else {
            $notDefine = false;
        }

        $pathParts = explode("/", trim($path, "/"));

        // Checking first level (permission for controller)
        if (isset($this->__permissions[$pathParts[0]]) && $this->__permissions[$pathParts[0]] === false) {
            return false;
        }

        // Checking detail permission
        if (!isset($this->__permissions[$path])) {
            return $notDefine;
        }

        // Not set permission case
        if (!isset($this->__permissions[$path]) && !isset($this->__permissions[$pathParts[0]])) {
            return $notDefine;
        }

        /*if (isset($this->__permissions[$pathParts[0] . DS . "all"])) {
        return $this->__permissions[$pathParts[0]] . DS . "all";
        }*/

        return $this->__permissions[$path];
    }

    public function isRoot()
    {
        if ($this->getEmail() == 'root@vietsol.net' && $this->getFirstName() == 'Root') {
            return true;
        }

        return false;
    }

    public function isPermissionSetup($path)
    {
        $moduleModel = VSModel::getInstance()->load('VSModuleModel');
        if (!$moduleModel->checkInstall('Permission')) {
            return true;
        }

        $permissionModel = VSModel::getInstance()->load('VSPermissionModel');

        return $permissionModel->checkExist($path);
    }
}
