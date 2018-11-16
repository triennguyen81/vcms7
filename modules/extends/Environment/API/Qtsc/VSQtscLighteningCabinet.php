<?php

require_once __DIR__.DS.'VSQtscLighteningCabinetPhase'.PHP_EXT;

class VSQtscLighteningCabinet extends VSEnvironmentLighteningCabinet {
    private $__phase1 = null;
    private $__phase2 = null;
    private $__phase3 = null;
    private $__formatedPreset = [];

    public function getFormatedPreset() {
        return $this->__formatedPreset;
    }
    
    public function getPowerConsumption() {
        return $this->__phase1->getPowerConsumption()
            + $this->__phase2->getPowerConsumption()
            + $this->__phase3->getPowerConsumption();
    }

    public function getTotalError($index = 0) {
        if(isset($this->{'__phase'.$index})) return $this->{'__phase'.$index}->getTotalError();

        return $this->__phase1->getTotalError()
            + $this->__phase2->getTotalError()
            + $this->__phase3->getTotalError();
    }

    public function __construct($data = []) {
        // Tranlaste some array key
        $data['longitude'] = $data['longtitude'];

        parent::__construct($data);

        $this->__phase1 = new VSQtscLighteningCabinetPhase(1, $data);
        $this->__phase2 = new VSQtscLighteningCabinetPhase(2, $data);
        $this->__phase3 = new VSQtscLighteningCabinetPhase(3, $data);

        foreach($data['formated_preset'] as $row) {
            $this->__formatedPreset[] = [
                'time' => VSDateTime::createFromFormat('Hi', $row['time']),
                'power' => $row['power'],
                'p1' => $row['p1'],
                'p2' => $row['p2'],
                'p3' => $row['p3']
            ];
        }
    }
}
