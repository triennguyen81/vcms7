<?php
/**
 * Class VSPathEntity
 * @category Library
 * @package Path
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSPathEntity extends VSEntity {
    private static $__instance = null;
    protected $_real = "";
    protected $_alias = "";
    protected $_itemSlug = "";
    private $__altReal = "";
    private $__altAlias = "";

    public function getAltAlias() {
        return $this->__altAlias;
    }

    public function getAltReal() {
        return $this->__altReal;
    }

    public function setAltAlias($alias = "") {
        $this->__altAlias = $alias;
    }

    public function setAltReal($real="") {
        $this->__altReal = $real;
    }

    public function setItemSlug($itemSlug="") {
        $this->_itemSlug = trim($itemSlug,"/");
    }

    public function getAlias() {
        $alias = parent::getAlias();
        if($alias == "home") $alias = "";

        return $alias;
    }

    public function setAlias($alias = "") {
        $this->_alias = trim($alias,"/");
    }

    public function setReal($real="") {
        $this->_real = trim($real,"/");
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
