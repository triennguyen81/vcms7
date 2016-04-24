<?php

class VSContentEntity extends VSEntity {
    private $__grade;
    private $__user;
    private $__project;
    private $__dateFormat = "";

    public function getTime() {
        return date($this->__dateFormat,strtotime($this->getCreatedAt()));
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
