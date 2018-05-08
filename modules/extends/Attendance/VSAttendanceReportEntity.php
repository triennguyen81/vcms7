<?php
/**
 * Class VSAttendanceReportEntity
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Attendance 1.0.2
 */

class VSAttendanceReportEntity extends VSEntity {
    private $__user = null;
    private $__month = null;
    private $__startDate = null;
    private $__endDate = null;

    public function month() {
        if(null === $this->__month) {
            $this->__month = VSDateTime::createFromFormat(VSDateTime::DB_DATE, $this->getMonth());
        }

        return $this->__month;
    }

    public function endDate() {
        $month = $this->month();

        if(null === $this->__endDate) {
            $this->__endDate = VSDateTime::lastDayOfMonth($month->format('Y-m'));
        }

        return $this->__endDate;
    }

    public function startDate() {
        $month = $this->month();

        if(null === $this->__startDate) {
            $this->__startDate = VSDateTime::startOfMonth($month->format('Y-m'));
        }

        return $this->__startDate;
    }

    public function user() {
        return $this->__user;
    }

    public function setUser(VSAdminEntity $user) {
        $this->__user = $user;

        return $this;
    }

    public function getBaseHours() {
        return floor($this->getBaseMinutes()/60);
    }

    public function getWorkHours() {
        $workhours = floor($this->getWorkMinutes()/60);
        $minutes = $this->getWorkMinutes()%60;

        if($minutes >= 30) {
            $workhours++;
        }

        return $workhours;
    }

    public function init($data = [], $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        return $this;
    }
}
