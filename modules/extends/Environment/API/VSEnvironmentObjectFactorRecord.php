<?php
class VSEnvironmentObjectFactorRecord
{
    private $__factor       = null;
    private $__text         = 0;
    private $__textWithUnit = '';
    private $__value        = 0;
    private $__color        = '';
    private $__time         = null;

    public function getTextWithUnit()
    {
        return $this->__textWithUnit;
    }

    public function getValue()
    {
        return $this->__value;
    }

    public function getFactor()
    {
        return $this->__factor;
    }

    public function getTime()
    {
        return $this->__time;
    }

    public function __construct($data = [])
    {
        $this->__factor       = $data['factor'];
        $this->__text         = $data['text'];
        $this->__textWithUnit = $data['text_with_unit'];
        $this->__value        = $data['value'];
        $this->__color        = $data['color'];
        $this->__time         = $data['time'];
    }
}
