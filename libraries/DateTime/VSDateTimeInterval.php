<?php
/**
 * Class VSDateTimeInterval
 * @category Library
 * @package DateTime
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSDateTimeInterval extends DateInterval {
    private $__dti = null;

    public function toMinutes() {
        return $this->__dti->i+$this->__dti->h*60;
    }

    public function addMonth($number = 1) {
        $this->__dti->m += intval($number);

        return $this;
    }

    public function shiftToHours() {
        if($this->__dti->s > 59) {
            $min = floor($this->__dti->s/60);
            $this->__dti->i += $min;
            $this->__dti->s = $this->__dti->s%60;
        }

        if($this->__dti->i > 59) {
            $hour = floor($this->__dti->i/60);
            $this->__dti->h += $hour;
            $this->__dti->i = $this->__dti->i%60;
        }

        return $this;
    }

    public function format($format = '') {
        if($this->__dti->i > 59) {
            $this->__dti->h++;
            $this->__dti->i -= 60;
        }

        return $this->__dti->format($format);
    }

    public static function create(DateInterval $dti = null) {
        if(null === $dti) {
            $dti = new DateInterval('P0Y');
        }

        return new self($dti);
    }

    public function __construct(DateInterval $dti) {
        $this->__dti = $dti;
    }

    private function __getObject() {
        return $this->__dti;
    }

    public function add(DateInterval $dti) {
        if($dti instanceof VSDateTimeInterval) {
            $dti = $dti->__getObject();
        }

        foreach($dti as $property => $value) {
            if(!isset($this->__dti->$property)) continue;

            $this->__dti->$property += $value;
        }
    }
}
