<?php
/**
 * Class VSProjectEntity
 * @category Module
 * @package Project
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once VS_EXTEND_PATH."Label/VSLabelUsageEntity.php";

class VSProjectEntity extends VSLabelUsageEntity {
    protected $_startDate = "";
    protected $_endDate = "";
    private $__status;
    private $__circumstance;

    public function getCircumstance() {
        return $this->__circumstance;
    }

    public function getStatus() {
        return $this->__status;
    }

    public function setStatus(VSLabelEntity $status) {
        $this->__status = $status;
    }

    public function setCircumstance(VSLabelEntity $circumstance) {
        $this->__circumstance = $circumstance;
    }

    public function getEndDate($format="") {
        if(empty($format)) $format = VSSetting::s('datetime_date_format','d/m/Y');
        return date($format,strtotime($this->_endDate));
    }

    public function getStartDate($format="") {
        if(empty($format)) $format = VSSetting::s('datetime_date_format','d/m/Y');
        return date($format,strtotime($this->_startDate));
    }

    public function setEndDate($endDate="") {
        $this->_endDate = $endDate;
    }

    public function setStartDate($startDate="") {
        $this->_startDate = $startDate;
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
