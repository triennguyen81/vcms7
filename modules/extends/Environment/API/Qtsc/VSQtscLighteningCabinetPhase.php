<?php

class VSQtscLighteningCabinetPhase {
    private $__totalError = 0;
    private $__powerConsumption = 0;
    private $__formatedPreset = [];

    public function getStatusAtIndex($index = 0) {
        return $this->__formatedPreset[$index]['is_on'];
    }

    public function getPowerConsumption() {
        return $this->__powerConsumption;
    }

    public function getTotalError() {
        return $this->__totalError;
    }

    public static function create($number = 1, $data = []) {
        $phaseData = [
            'total_error' => $data['phase'.$number],
            'power_consumption' => $data['status']['power_consumption']['p'.$number],
        ];

        foreach($data['formated_preset'] as $row) {
            $phaseData['formated_preset'][] = [
                'time' => VSDateTime::createFromFormat('Hi', $row['time']),
                'is_on' => $row['p'.$number]?true:false
            ];
        }

        return new self($phaseData);
    }

    public function __construct($data = []) {
        $this->__totalError = $data['total_error'];
        $this->__powerConsumption = $data['power_consumption'];
        $this->__formatedPreset = $data['formated_preset'];
    }
}
