<?php
/**
 * Class VSHospitalExamReportEntity
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1.1
 */

class VSHospitalExamReportEntity extends VSEntity {
    private $__patient = null;
    private $__date = null;

    public function date() {
        if(null === $this->__date) {
            $this->__date = VSDateTime::createFromFormat(VSDateTime::DB_DATE, $this->getDate());
        }

        return $this->__date;
    }

    public function patient() {
        return $this->__patient;
    }

    public function setPatient(VSHospitalPatientEntity $patient) {
        $this->__patient = $patient;

        return $this;
    }
}
