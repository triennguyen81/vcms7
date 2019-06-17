<?php
/**
 * Class VSHospitalDoctorEntity
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5
 */
class VSHospitalDoctorEntity extends VSEntity {
    private $__profile = null;

    public function profile() {
        return $this->__profile;
    }
    
    public function getRealPath() {
        return 'hospital/doctordetail/'.$this->getId();
    }

    public function getLastName() {
        return $this->__profile->getLastName();
    }

    public function getFirstName() {
        return $this->__profile->getFirstName();
    }

    public function fullname() {
        return $this->__profile->fullname();
    }

    public function setProfile(VSProfileEntity $profile) {
        $this->__profile = $profile;

        return $this;
    }
}
