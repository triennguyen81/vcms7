<?php
/**
 * Class VSGroupEntity
 */

class VSPermissionGroupEntity extends VSEntity {
    private $__permissions = array();

    /**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

    public function __construct()  {
        parent::__construct();
    }

    public function hasPermissionId($permissionId = 0) {
        if(isset($this->__permissions[$permissionId])) return true;

        return false;
    }

    public function addPermission($permission) {
        if(!$permission instanceof VSPermissionEntity) {
            throw new VSException(__METHOD__.' - Object must be instance of VSPermissionEntity');
        }

        $this->__permissions[$permission->getId()] = $permission;
    }
}
