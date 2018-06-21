<?php
/**
 * Class VSAttendanceEntity
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceEntity extends VSEntity {
    private $__user = null;
    private $__checkInTime = null;
    private $__checkOutTime = null;

    public function getDuration() {
        $handler = VSAttendanceHandler::getInstance();

        return $handler->calculateDuration($this);
    }

    public function isCheckIn() {
        return empty($this->getEndTime());
    }

    public function checkOutTime() {
        if(null === $this->__checkOutTime) {
            $this->__checkOutTime = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getEndTime());
        }

        return $this->__checkOutTime;
    }

    public function checkInTime() {
        if(null === $this->__checkIntime) {
            $this->__checkInTime = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getStartTime());
        }

        return $this->__checkInTime;
    }

    public function user() {
        return $this->__user;
    }

    public function setUser(VSAdminEntity $user) {
        $this->__user = $user;
        return $this;
    }
}
