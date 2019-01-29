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

    public function getGenderText() {
        $lang = VSLanguage::loadLanguage();

        switch ($this->getGender()) {
            case 1:
                return $lang->t('user_gender_male', 'Nam');
            case 2:
                return $lang->t('user_gender_female', 'Nữ');
            case 3:
                return $lang->t('user_gender_other', 'Khác');
        }
    }

    public function department() {
        return $this->__department;
    }

    public function setDeparment(VSLabelEntity $department) {
        $this->__department = $department;
        return $this;
    }

    public function getName() {
        $lang = VSLanguage::loadLanguage();
        $fullnameString = $lang->t('profile_fullname_var', '{last_name} {first_name}');

        return strtr($fullnameString, [
            '{last_name}' => $this->getLastName(),
            '{first_name}' => $this->getFirstName()
        ]);
    }
}
