<?php
/**
 * Class VSProjectWebsiteEntity
 * @category Module
 * @package Project
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once VS_EXTEND_PATH."Label/VSLabelUsageEntity.php";

class VSProjectWebsiteEntity extends VSLabelUsageEntity {
    protected $_launchedDate = "";
    protected $_domainAge = "";

    private $__projectIds = array();
    private $__dateFormat = "";

    public function getDomainAge() {
        return date($this->__dateFormat,strtotime($this->_domainAge));
    }

    public function getLaunchedDate() {
        return date($this->__dateFormat,strtotime($this->_launchedDate));
    }

    public function setDomainAge($domainAge = "") {
        $this->_domainAge = $domainAge;
    }

    public function setLaunchedDate($launchedDate = "") {
        $this->_launchedDate = $launchedDate;
    }

    public function hasProject($id) {
        if(in_array($id, $this->__projectIds)) return true;

        return false;
    }

    public function addProjectIds($ids = array()) {
        $this->__projectIds = array_merge($ids, $this->__projectIds);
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
        $this->__dateFormat = VSSetting::s('datetime_date_format','d/m/Y');
    }
}
