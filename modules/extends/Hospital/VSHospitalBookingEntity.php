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
    public function getName() {
        return $this->getFirstName().' '.$this->getLastName();
    }
}
