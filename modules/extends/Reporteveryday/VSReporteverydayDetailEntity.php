<?php

class VSReporteverydayDetailEntity extends VSEntity
{	
	protected $_reportDetail = array();
    /**
     * GetInstance
     * @return $__instance
     */
    public function __construct()
    {

    }
    public function addReportDetail($reportDetail= array()){
    	$this->_reportDetail = $reportDetail;
    }

    public function getReportDetail(){
    	return $this->_reportDetail;
    }
}
