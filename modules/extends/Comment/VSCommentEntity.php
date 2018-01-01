<?php
/**
 * Class VSCommentEntity
 * @category Module
 * @package Comment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCommentEntity extends VSEntity {
    private $__author;
    private $__dateFormat = "";

    public function getTime() {
        return date($this->__dateFormat,strtotime($this->getCreatedAt()));
    }

    public function getAuthor() {
        return $this->__author;
    }

    public function setAuthor(VSAdminEntity $user) {
        $this->__author = $user;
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
