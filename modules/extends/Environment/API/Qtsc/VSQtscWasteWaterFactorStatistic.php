<?php

class VSQtscWasteWaterFactorStatistic extends VSEnvironmentFactorStatistic {
    public function __construct($data = []) {
        $data['factor'] = VSQtscAPI::getWasteWaterFactorById($data['CnlNum']);
        $data['total'] = $data['Total'];
        $data['warning'] = $data['Warning'];
        
        parent::__construct($data);
    }
}
