<?php
/**
 * Class VSProjectEntity
 * @author BabyWolf (Tony Nguyen)
 */

class VSProjectEntity extends VSEntity {
    protected $_startDate = "";
    protected $_endDate = "";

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
