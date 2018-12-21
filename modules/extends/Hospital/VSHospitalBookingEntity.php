<?php
/**
 * Class VSHospitalBookingEntity
 * @category Module
 * @package booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Booking 1.1
 */

class VSHospitalBookingEntity extends VSEntity {
    private $__department = null;

    public function department() {
        return $this->__department;
    }
    
    public function setDeparment(VSLabelEntity $department) {
        $this->__department = $department;
        return $this;
    }

    public function getName() {
        return $this->getFirstName().' '.$this->getLastName();
    }
}
