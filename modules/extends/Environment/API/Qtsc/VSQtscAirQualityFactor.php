<?php

class VSQtscAirQualityFactor extends VSEnvironmentAirQualityFactor
{
    const MAP_UNITS = [
        'ppm', 'ppm', 'ppm', 'ppm', 'ug/m<sup>3</sup>', 'ug/m<sup>3</sup>', 'ug/m<sup>3</sup>',
        '<sup>o</sup>C', '%', 'PA', 'kph', 'Deg', 'kph', 'Deg', 'dB', 'W/m<sup>2</sup>',
        '<sup>o</sup>C', '%'
    ];

    private $__unit = '';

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

        $this->__unit = self::MAP_UNITS[$this->getId()];
    }
}
