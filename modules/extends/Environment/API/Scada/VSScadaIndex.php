<?php
class VSScadaIndex
{
    private $__channelNumber = 0;
    private $__value         = 0;
    private $__stat          = 0;
    private $__text          = '';
    private $__textWithUnit  = '';
    private $__color         = '';

    public function color() {
        return $this->__color;
    }
    
    public function textWithUnit()
    {
        return $this->__textWithUnit;
    }

    public function channelNumber()
    {
        return $this->__channelNumber;
    }

    public function __construct($data = array())
    {
        $this->__channelNumber = $data['CnlNum'];
        $this->__value         = $data['Val'];
        $this->__stat          = $data['Stat'];
        $this->__text          = $data['Text'];
        $this->__textWithUnit  = $data['TextWithUnit'];
        $this->__color         = $data['Color'];
        if($this->__color == "Black")
			$this->__color         = "white";
    }
}
