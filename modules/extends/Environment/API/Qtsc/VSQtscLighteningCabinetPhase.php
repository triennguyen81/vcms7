<?php

class VSQtscLighteningCabinetPhase {
    private $__totalError = 0;
    private $__powerConsumption = 0;

    public function getPowerConsumption() {
        return $this->__powerConsumption;
    }

    public function getTotalError() {
        return $this->__totalError;
    }

    public function __construct($number = 1, $data = []) {
        $this->__totalError = $data['phase'.$number];
        $this->__powerConsumption = $data['status']['power_consumption']['p'.$number];
    }
}
