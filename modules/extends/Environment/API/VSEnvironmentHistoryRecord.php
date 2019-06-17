<?php
class VSEnvironmentHistoryRecord {
    private $__time = null;
    private $__objectRecords = [];

    public function getTime() {
        return $this->__time;
    }
    
    public function getObjectRecords() {
        return $this->__objectRecords;
    }

    public function addObjectRecord(VSEnvironmentObjectObjectRecord $objectRecord) {
        $this->__objectRecords[] = $objectRecord;

        return $this;
    }

    public function __construct($data = []) {
        $this->__time = VSDateTime::createFromFormat('U', $data['time']);
    }
}
