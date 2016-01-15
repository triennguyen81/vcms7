<?php
/**
 * Class VSAdminMenuEntity
 */

class VSAdminmenuEntity extends VSEntity {
    private $__lang;
    private $__active = FALSE;
    private $__children;
    private $__ignoredMethods = array('Title');

    protected $_parentId;
    protected $_title;
    protected $_path;
    protected $_status;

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

        if(VS_ADMIN) $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();
    }

    public function init($data = array()) {
        return parent::init($data,$this->__ignoredMethods);
    }

    public function isActive() {
        return $this->__active;
    }

    public function setActive() {
        $this->__active = TRUE;
    }

    public function removeTitle() {
        return $this->__lang->remove('adminmenu_item_'.$this->getId());
    }

    public function hasChild() {
        if(empty($this->__children)) return false;
        return true;
    }

    public function getChildren() {
        return $this->__children;
    }

    public function addChild($child) {
        if(get_class($child)!="VSAdminMenuItem") {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - child must be VSAdminMenuItem object: ".__LINE__);
            return;
        }
        $this->__children[$child->getId()] = $child;
    }

    public function setTitle($title = "") {
        if(!$title) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Title can not be set to null: ".__LINE__);
            return;
        }

        if(!$this->getId()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Id must be set before setting title: ".__LINE__);
            return;
        }

        $this->__lang->set('adminmenu_item_'.$this->getId(),$title);
        $this->_title = $title;

        return true;
    }

    public function setPath($path = "") {
        $this->_path = strtolower($path);
    }

    public function setStatus($status = false) {
        if($status) $status = true;
        else $status = false;
        $this->_status = $status;
    }

    public function getTitle($shiftChar='') {
        $level = 1;
        if($this->_parentId) $level = 2;
        $title = $this->__lang->t('adminmenu_item_'.$this->getId());

        if($shiftChar) return str_repeat($shiftChar,$level).$title;

        return $title;
    }
}
