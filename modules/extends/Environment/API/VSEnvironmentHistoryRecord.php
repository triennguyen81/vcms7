<?php
class VSEnvironmentHistoryRecord {
    private $__time = null;
    private $__factorRecords = [];

    public function __construct($data = []) {
        $this->__time = VSDateTime::createFromFormat('U', $data['time']);
    }

    public function getFactorRecords() {
        return $this->__factorRecords;
    }

    public function addFactorRecord(VSEnvironmentObjectFactorRecord $factorRecord) {
        $this->__factorRecords[] = $factorRecord;

        return $this;
    }
}
