<?php
class VSEnvironmentSupplyWaterFactorRecord extends VSEnvironmentObjectRecord {
    public function __construct($data = []) {
        $data['object'] = $data['factor'];

        parent::__construct($data);
    }

    public function getFactor() {
        return $this->getObject();
    }
}
