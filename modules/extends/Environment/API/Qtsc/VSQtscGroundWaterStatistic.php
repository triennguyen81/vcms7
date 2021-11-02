<?php

class VSQtscGroundWaterStatistic extends VSEnvironmentStatistic {
    public function getFactorRecords() {
        return $this->getObjectRecords();
    }
    
    public function getByFactor(VSQtscGroundWaterFactor $factor) {
        return $this->getByObject($factor);
    }

    public function factorTotalWarning() {
        return $this->objectTotalWarning();
    }

    public function factorTotalNormal() {
        return $this->objectTotalNormal();
    }

    public function getFactors() {
        return $this->getObjects();
    }
}
