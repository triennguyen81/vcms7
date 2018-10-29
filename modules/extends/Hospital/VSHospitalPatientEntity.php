<?php
/**
 * Class VSHospitalPatientEntity
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1.1
 */

class VSHospitalPatientEntity extends VSEntity {
    private $__user = null;

    public function toArray() {
        $userData = [];
        if(null !== $this->__user) {
            $userData = $this->__user->toArray();
        }

        return VSArray::merge(parent::toArray(), $userData);
    }

    public function user() {
        return $this->__user;
    }

    public function setUser(VSUserEntity $user) {
        $this->__user = $user;

        return $this;
    }
}
