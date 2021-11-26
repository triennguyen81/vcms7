<?php
/**
 * Class VSQtscSupplyWaterFactor
 * @category Module
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, QtscAPI 1.2
 */

class VSQtscSupplyWaterFactor extends VSEnvironmentSupplyWaterFactor
{
    const MAP_UNITS = ['', 'mg/l', 'kPA'];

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

        $this->__unit = self::MAP_UNITS[$this->getId()-1];
    }
}
