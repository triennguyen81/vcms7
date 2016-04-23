<?php
/**
 * Class VSContentRequestEntity
 * @category Module
 * @package Content
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

// require_once VS_EXTEND_PATH."Label/VSLabelUsageEntity.php";

class VSContentRequestEntity extends VSEntity {
    const CANCEL = 0; // Request canceled
    const ACTIVE = 1; // Active status, status after submit request
    const ASSIGNED = 2;
    const WRITING = 3;
    const WRITTEN = 4;

    private $__grade;
    private $__user;
    private $__assign;
    private $__project;
    private $__keywords = array();

    private $__dateFormat = "";

    public function cancelable() {
        if($this->getStatus() < self::ACTIVE ||
        $this->getStatus() > self::ASSIGNED) return false;

        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        if(!$admin->hasPermission('content/request/cancel') ||
        !$this->isRequestor()) return false;

        return true;
    }

    public function isWriter() {
        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        if($this->__assign->getId() == $admin->getId()) {
            return true;
        }

        return false;
    }

    public function isRequestor() {
        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        if($this->__user->getId() == $admin->getId()) {
            return true;
        }

        return false;
    }

    public function isActive() {
        if($this->getStatus() == self::ACTIVE) return true;

        return false;
    }

    public function isWritten() {
        if($this->getStatus() == self::WRITTEN) return true;

        return false;
    }

    public function isAssigned() {
        if($this->getStatus() == self::ASSIGNED) return true;

        return false;
    }

    public function isWriting() {
        if($this->getStatus() == self::WRITING) return true;

        return false;
    }

    public function isCancelled() {
        if($this->getStatus() == self::CANCEL) return true;

        return false;
    }

    public function getKeywords() {
        return $this->__keywords;
    }

    public function addKeywords($keywords = array()) {
        if(!is_array($keywords)) return;

        $this->__keywords = array_merge($keywords,$this->__keywords);
    }

    public function getTime() {
        return date($this->__dateFormat,strtotime($this->getCreatedAt()));
    }

    public function getAssign() {
        return $this->__assign;
    }

    public function setAssign(VSAdminEntity $assign) {
        $this->__assign = $assign;
    }

    public function getProject() {
        return $this->__project;
    }

    public function setProject(VSProjectEntity $project) {
        $this->__project = $project;
    }

    public function getUser() {
        return $this->__user;
    }

    public function setUser(VSAdminEntity $user) {
        $this->__user = $user;
    }

    public function getGrade() {
        return $this->__grade;
    }

    public function setGrade(VSLabelEntity $grade) {
        $this->__grade = $grade;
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
        $this->__dateFormat = VSSetting::s('datetime_datetime_format','d/m/Y H:i:s');
    }
}
