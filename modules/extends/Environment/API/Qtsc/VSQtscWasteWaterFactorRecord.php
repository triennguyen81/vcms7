<?php

class VSQtscWasteWaterFactorRecord extends VSEnvironmentWasteWaterFactorRecord
{
    public function __construct($data = [])
    {
        $data['factor']         = VSQtscAPI::getWasteWaterFactorById($data['cnlnum']);
        $data['text_with_unit'] = $data['textwithunit'];
        if (!empty($data['event_timestamp'])) {
            $data['time'] = VSDateTime::createFromFormat('U', $data['event_timestamp']);
        }

        parent::__construct($data);
    }
}
