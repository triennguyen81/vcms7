<?php
/**
 * Class VSAdminEntity
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSAdminEntity extends VSEntity
{
    private static $__instance = null;
    private $__groups          = array();
    private $__roles           = array();
    private $__permissions     = array();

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

    public function setPermission($path, $type)
    {
        if (empty($path)) {
            throw new VSException(__METHOD__ . " - Path cannot be empty to add permission");
        }

        $this->__permissions[$path] = $type;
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

    public function hasPermission($path)
    {
        // Root has all access
        if ($this->isRoot()) {
            return true;
        }

        // If permission module is not installed, user has all access
        if (VSModule::checkInstall('Permission')) {
            return true;
        }

        // Initalize for not defined permission type
        // If type is 'Allow', then all not define is allow, else disallow
        if (PERMISSION_TYPE == 'Allow') {
            $notDefine = true;
        } else {
            $notDefine = false;
        }

        // Not set permission case
        if (!isset($this->__permissions[$pathParts[0]])) {
            return $notDefine;
        }

        // Checking first level (permission for controller)
        if ($this->__permissions[$pathParts[0]] === false) {
            return false;
        }

        // Checking detail permission
        if (!isset($this->__permissions[$path])) {
            return $notDefine;
        }

        return $this->__permissions[$path];
    }

    public function isRoot()
    {
        if ($this->getEmail() == 'root@vietsol.net' && $this->getFirstName() == 'Root') {
            return true;
        }

        return false;
    }

    public function hasRole($roleId)
    {
        $roleId = intval($roleId);

        if (isset($this->__roles[$roleId])) {
            return true;
        }

        return false;
    }

    public function isInGroup($groupId)
    {
        $groupId = intval($groupId);

        if (isset($this->__groups[$groupId])) {
            return true;
        }

        return false;
    }

    public function addRole($role)
    {
        if (!$role instanceof VSPermissionRoleEntity) {
            throw new VSException(__METHOD__ . " - Role must be instance of VSPermissionRoleEntity");
        }

        $this->__roles[$role->getId()] = $role;
    }

    public function addGroup($group)
    {
        if (!$group instanceof VSPermissionGroupEntity) {
            throw new VSException(__METHOD__ . " - Group must be instance of VSPermissionGroupModel");
        }

        $this->__groups[$group->getId()] = $group;
    }
}
