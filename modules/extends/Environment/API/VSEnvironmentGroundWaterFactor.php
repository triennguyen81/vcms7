<?php
/**
 * Class VSEnvironmentWasteWaterFactor
 * This class represent object of waste water.
 * @category Module
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1, Environment 1.0
 */

class VSEnvironmentGroundWaterFactor extends VSEnvironmentObject {
    private $__description = '';
    private $__minValue    = 0;
    private $__maxValue    = 0;
    // private $__minRange    = 0;
    // private $__maxRange    = 0;
    // private $__gaugeStep   = 0;
    private $__status = null;

    public function getStatus() {
        return $this->__status;
    }

    public function getGaugeStep()
    {
        // return $this->__gaugeStep;
        return ($this->__maxValue - $this->__minValue)/5;
    }

    // public function getMaxRange()
    // {
    //     return $this->__maxRange;
    // }

    // public function getMinRange()
    // {
    //     return $this->__minRange;
    // }

    public function getMaxValue()
    {
        return $this->__maxValue;
    }

    public function getMinValue()
    {
        return $this->__minValue;
    }

    public function getDescription()
    {
        return $this->__description;
    }

    public function __construct($data = []) {
        parent::__construct($data);

        $this->__description = $data['description'];
        $this->__minValue    = $data['min_value'];
        $this->__maxValue    = $data['max_value'];
        $this->__status = $data['status'];
        
        // $this->__minRange    = $data['min_range'];
        // $this->__maxRange    = $data['max_range'];
        // $this->__gaugeStep   = $data['gauge_step'];
    }
}
