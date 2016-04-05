<?php
/**
 * Class VSPathEntity
 */

class VSPathEntity extends VSEntity {
    private static $__instance = null;
    protected $_real = "";
    protected $_alias = "";
    protected $_itemSlug = "";
    private $__disallowEdit = false;
    private $__type = VSPath::NON_REDIRECT;

    public function getType() {
        if($this->__type == VSPath::REDIRECT) {
            return VSLanguageBackend::getInstance()->t('path_type_redirect',"Chuyển hướng");
        }

        return VSLanguageBackend::getInstance()->t('path_type_none',"Đích");
    }

    public function setType($type=0) {
        $this->__type = $type;
    }

    public function disallowEdit() {
        return $this->__disallowEdit;
    }

    public function setDisallowEdit() {
        $this->__disallowEdit = true;
    }

    public function setItemSlug($itemSlug="") {
        $this->_itemSlug = trim($itemSlug,"/");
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
