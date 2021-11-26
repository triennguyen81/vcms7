<?php
class VSEnvironmentObjectRecord
{
    private $__object       = null;
    private $__text         = 0;
    private $__textWithUnit = '';
    private $__value        = 0;
    private $__color        = '';
    private $__time         = null;
    private $__status = null;

    public function getStatus() {
        return $this->__status;
    }
    
    public function getTextWithUnit()
    {
        return $this->__textWithUnit;
    }

    public function getValue()
    {
        return $this->__value;
    }

    public function getObject()
    {
        return $this->__object;
    }

    public function getTime()
    {
        return $this->__time;
    }

    public function __construct($data = [])
    {
        $this->__object       = $data['object'];
        $this->__text         = $data['text'];
        $this->__textWithUnit = $data['text_with_unit'];
        $this->__value        = $data['value'];
        $this->__color        = $data['color'];
        $this->__time         = $data['time'];
        $this->__status = $data['status'];
    }
}
