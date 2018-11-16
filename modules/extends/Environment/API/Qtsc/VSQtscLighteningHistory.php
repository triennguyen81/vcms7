<?php

class VSQtscLighteningHistory extends VSEnvironmentHistory {
    public function getCabinets() {
        return $this->getObjects();
    }
    
    public function getPowerConsumption() {
        $powerConsumption = 0;
        foreach($this->getObjects() as $cabinet) {
            $powerConsumption += $cabinet->getPowerConsumption();
        }

        return $powerConsumption;
    }
}
