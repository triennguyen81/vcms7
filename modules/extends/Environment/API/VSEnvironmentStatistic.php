<?php
class VSEnvironmentStatistic {
    private $__factors = [];
    private $__factorStatistics = [];
    private $__factorRecords = [];
    private $__paging = null;
    private $__totalRecords = 0;

    public function setTotalRecords($totalRecords = 0) {
        $this->__totalRecords = $totalRecords;

        return $this;
    }

    public function getPaging() {
        return $this->__paging;
    }
    
    public function setPaging(VSPaging $paging) {
        $this->__paging = $paging;

        return $this;
    }

    public static function create($factors = []) {
        return new static($factors);
    }

    public function getFactorStatisticByFactor(VSEnvironmentObjectFactor $factor) {
        return $this->__factorStatistics[$factor->getId()];
    }

    public function __construct($factors = []) {
        $this->addFactors($factors);
    }

    public function getFactorRecords() {
        return $this->__factorRecords;
    }

    public function addFactorRecord(VSEnvironmentObjectFactorRecord $factorRecord) {
        $this->__factorRecords[] = $factorRecord;

        return $this;
    }

    public function addFactorStatistic(VSEnvironmentFactorStatistic $factorStatistic) {
        $this->__factorStatistics[$factorStatistic->getId()] = $factorStatistic;

        return $this;
    }

    public function getFactors() {
        return $this->__factors;
    }

    public function addFactors($factors = []) {
        $this->__factors = $factors;

        return $this;
    }
}
