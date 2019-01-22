<?php

require_once __DIR__.DS.'VSQtscLighteningCabinetPhase'.PHP_EXT;

class VSQtscLighteningCabinet extends VSEnvironmentLighteningCabinet {
    const MAP_POWER_PRODUCE = [
        '00' => '100',
        '01' => '97',
        '02' => '93',
        '03' => '90',
        '04' => '86',
        '05' => '83',
        '06' => '79',
        '07' => '76',
        '08' => '72',
        '09' => '69',
        '10' => '66',
        '11' => '62',
        '12' => '59',
        '13' => '56',
        '14' => '53',
        '15' => '50'
    ];

    private $__phase1 = null;
    private $__phase2 = null;
    private $__phase3 = null;
    private $__formatedPreset = [];
    private $__lightPoles = [];

    public function isOnNow() {
        return $this->__phase1->isOnNow() || $this->__phase2->isOnNow() || $this->__phase3->isOnNow();
    }

    public function getLightPoles() {
        return $this->__lightPoles;
    }

    public function addLightPole(VSQtscLighteningLightPole $lightPole) {
        $this->__lightPoles[] = $lightPole;

        return $this;
    }

    public function getPhase3() {
        return $this->__phase3;
    }

    public function getPhase2() {
        return $this->__phase2;
    }

    public function getPhase1() {
        return $this->__phase1;
    }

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

        $this->__phase1 = VSQtscLighteningCabinetPhase::create(1, $data);
        $this->__phase2 = VSQtscLighteningCabinetPhase::create(2, $data);
        $this->__phase3 = VSQtscLighteningCabinetPhase::create(3, $data);

        foreach($data['formated_preset'] as $row) {
            $this->__formatedPreset[] = [
                'time' => VSDateTime::createFromFormat('Hi', $row['time']),
                'power_produce' => self::MAP_POWER_PRODUCE[$row['power']]
            ];
        }
    }
}
