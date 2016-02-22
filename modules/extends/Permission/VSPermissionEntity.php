<?php
/**
 * Class VSPermissionEntity
 */

class VSPermissionEntity extends VSEntity {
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

    public function isRoot() {
        if(strstr(trim($this->getPath(),"/"),"/")) return false;

        return true;
    }
}
