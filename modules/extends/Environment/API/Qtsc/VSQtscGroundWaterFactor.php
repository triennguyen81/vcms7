<?php

class VSQtscGroundWaterFactor extends VSEnvironmentGroundWaterFactor
{
    const MAP_UNITS = ['m<sup>3</sup>', 'm', 'm', '<sup>o</sup>C'];

    private $__unit = '';
    private $__isIgnore = false;

    public function isIgnore() {
        return $this->__isIgnore;
    }

    public function getUnit() {
        return $this->__unit;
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
