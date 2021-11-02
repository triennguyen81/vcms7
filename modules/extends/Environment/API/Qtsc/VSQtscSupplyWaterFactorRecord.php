<?php

class VSQtscSupplyWaterFactorRecord extends VSEnvironmentSupplyWaterFactorRecord
{
    public function __construct($data = [])
    {
        $data['factor']         = VSQtscAPI::getSupplyWaterFactorById($data['cnlnum']);
        $data['text_with_unit'] = $data['textwithunit'];
        if (!empty($data['event_timestamp'])) {
            $data['time'] = VSDateTime::createFromFormat('U', $data['event_timestamp']);
        }

        parent::__construct($data);
    }
}
