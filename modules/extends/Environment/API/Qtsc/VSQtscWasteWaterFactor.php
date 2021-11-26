<?php

class VSQtscWasteWaterFactor extends VSEnvironmentWasteWaterFactor
{
    const MAP_UNITS = [
        'mg/l', 'mg/l', 'mg/l', 'mg/l',
        'm<sup>3</sup>/day', 'mg/l', 'mg/l', '',
        'mg/l', 't<sup>o</sup>C', 'mg/l', 'μS',
    ];

    private $__unit = '';
    private $__isIgnore = false;

    public function getUnit() {
        return $this->__unit;
    }

    public function isIgnore() {
        return $this->__isIgnore;
    }
    
    public function __construct($data = [])
    {
        // Tranlaste some array key
        $data['description'] = $data['desc'];
        $data['min_value']   = $data['min_val'];
        $data['max_value']   = $data['max_val'];

        parent::__construct($data);

        $this->__unit = self::MAP_UNITS[$this->getId()-1];
        $this->__isIgnore = $data['is_ignore'];
    }
}
