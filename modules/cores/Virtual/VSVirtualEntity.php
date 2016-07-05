<?php
/**
 * Class VSVirtualEntity
 */

class VSVirtualEntity extends VSEntity {
	protected $_class = "";
    protected $_parentClass = "";

    public function setParentClass($class="") {
        $this->_parentClass = ucfirst(preg_replace('~[^a-z0-9]+~i', '', $class));
    }

    public function setClass($class="") {
        $this->_class = ucfirst(preg_replace('~[^a-z0-9]+~i', '', $class));
    }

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
}
