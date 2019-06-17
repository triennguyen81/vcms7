<?php
class VSEnvironmentHistory {
    private $__objects = [];
    // private $__objectStatistics = [];
    private $__paging = null;
    private $__totalRecords = 0;
    private $__records = [];

    public function getRecords() {
        return $this->__records;
    }

    public function addRecord(VSEnvironmentHistoryRecord $record) {
        $this->__records[] = $record;

        return $this;
    }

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

    public static function create($objects = []) {
        return new static($objects);
    }

    // public function getObjectStatisticByObject(VSEnvironmentObjectObject $object) {
    //     return $this->__objectStatistics[$object->getId()];
    // }

    public function __construct($objects = []) {
        $this->addObjects($objects);
    }

    // public function addObjectStatistic(VSEnvironmentObjectStatistic $objectStatistic) {
    //     $this->__objectStatistics[$objectStatistic->getId()] = $objectStatistic;
    //
    //     return $this;
    // }

    public function getObjectById($id = 0) {
        if(!isset($this->__objects[$id])) return null;

        return $this->__objects[$id];
    }

    public function getObjects() {
        return $this->__objects;
    }

    public function addObjects($objects = []) {
        $this->__objects = $objects;

        return $this;
    }
}
