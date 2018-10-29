<?php

class VSEnvironmentObjectFactor
{
    private $__id          = 0;
    private $__name        = 0;
    private $__description = '';
    private $__minValue    = 0;
    private $__maxValue    = 0;
    private $__minRange    = 0;
    private $__maxRange    = 0;
    private $__gaugeStep   = 0;
    
    public function getGaugeStep()
    {
        return $this->__gaugeStep;
    }

    public function getMaxRange()
    {
        return $this->__maxRange;
    }

    public function getMinRange()
    {
        return $this->__minRange;
    }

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

    public function getName()
    {
        return $this->__name;
    }

    public function getId()
    {
        return $this->__id;
    }

    public function __construct($data)
    {
        $this->__id          = $data['id'];
        $this->__name        = $data['name'];
        $this->__description = $data['description'];
        $this->__minValue    = $data['min_value'];
        $this->__maxValue    = $data['max_value'];
        $this->__minRange    = $data['min_range'];
        $this->__maxRange    = $data['max_range'];
        $this->__gaugeStep   = $data['gauge_step'];
    }
}
