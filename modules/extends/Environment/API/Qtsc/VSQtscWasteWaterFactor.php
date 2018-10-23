<?php

class VSQtscWasteWaterFactor extends VSEnvironmentWasteWaterFactor {
    public function __construct($data = []) {
        // Tranlaste some array key
        $data['description'] = $data['desc'];
        $data['min_value'] = $data['min_val'];
        $data['max_value'] = $data['max_val'];

        parent::__construct($data);
    }
}
