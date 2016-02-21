<?php
/**
 * Class VSAdminEntity
 */

class VSAdminEntity extends VSEntity
{
    private static $__instance = null;
    private $__lang;
    private $__groups = array();
    private $__roles = array();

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
        $this->__lang = VSLanguageBackend::getInstance();
    }

    public function hasRole($roleId) {
        $roleId = intval($roleId);

        if(isset($this->__roles[$roleId])) return true;

        return false;
    }

    public function isInGroup($groupId) {
        $groupId = intval($groupId);

        if(isset($this->__groups[$groupId])) return true;

        return false;
    }

    public function addRole($role) {
        if(!$role instanceof VSPermissionRoleEntity) {
            throw new VSException(__METHOD__." - Role must be instance of VSPermissionRoleEntity");
        }

        $this->__roles[$role->getId()] = $role;
    }

    public function addGroup($group) {
        if(!$group instanceof VSPermissionGroupEntity) {
            throw new VSException(__METHOD__." - Group must be instance of VSPermissionGroupModel");
        }

        $this->__groups[$group->getId()] = $group;
    }
}
