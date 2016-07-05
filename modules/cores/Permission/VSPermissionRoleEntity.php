<?php
/**
 * Class VSPermissionRoleEntity
 */

class VSPermissionRoleEntity extends VSEntity {
    private $__groups = array();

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

    public function hasGroup($groupId) {
        if(isset($this->__groups[$groupId])) return true;

        return false;
    }

    public function getGroups() {
        return $this->__groups;
    }

    public function addGroup($group) {
        if(!$group instanceof VSPermissionGroupEntity) {
            throw new VSException(__METHOD__." - Object must be instance of VSPermissionGroupEntity");
        }

        $this->__groups[$group->getId()] = $group;
    }
}
