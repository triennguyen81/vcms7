<?php
/**
 * Class VSVirtualEntity
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSVirtualEntity extends VSEntity {
	/**
	 * Class of virtual module.
	 * @var string
	 */
	protected $_class = '';
	/**
	 * Parent class of virtual module. It's the real module.
	 * @var string
	 */
    protected $_parentClass = '';

    public function setParentClass($class='') {
        $this->_parentClass = ucfirst(VSString::alphaNumeric($class));
    }

    public function setClass($class='') {
        $this->_class = ucfirst(VSString::alphaNumeric($class));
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
