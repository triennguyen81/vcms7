<?php
class VSQtscLighteningHistoryRecord extends VSEnvironmentHistoryRecord {
    private $__errors = [];
    private $__powerConsumption = [];
    private $__cabinet = null;

    public function getPowerConsumption() {
        $powerConsumption = 0;
        foreach($this->__powerConsumption as $power) {
            $powerConsumption += floatval(VSString::replace($power, ','));
        }

        return $powerConsumption;
    }

    public function countPhaseError($index = 0) {
        return count($this->getPhaseErrors($index));
    }

    public function getStringOfPhaseError($index = 0) {
        return $this->__errors[$index];
    }

    public function getPhaseErrors($index = 0) {
        if(empty($this->__errors)) return [];

        $stringPhaseErrors = $this->__errors[$index];

        $errors = [];
        for($i = 0; $i < strlen($stringPhaseErrors); $i+=3) {
            $errorId = substr($stringPhaseErrors, $i, 2);
            $errorCode = substr($stringPhaseErrors, $i+2, 1);

            if(empty($errorId) || empty($errorCode)) continue;

            $errors[$errorId] = $errorCode;
        }

        return $errors;
    }

    public function getCabinet() {
        return $this->__cabinet;
    }

    public function addCabinet($cabinet = null) {
        $this->__cabinet = $cabinet;
    }

    public function __construct($data = []) {
        $data['time'] = $data['event_timestamp'];

        $this->__errors = VSString::explode($data['error'], '#');

        if(!empty($data['power_comsumption'])) {
            $this->__powerConsumption = VSString::explode($data['power_comsumption'], '|');
        }

        parent::__construct($data);
    }
}
