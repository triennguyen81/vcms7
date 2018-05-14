<?php
/**
 * Class VSAttendanceWorkhourEntity
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Attendance 1.0.1
 */

class VSAttendanceWorkhourEntity extends VSEntity
{
    private $__startTime = null;
    private $__endTime   = null;

    public function sessionDuration() {
        return $this->__startTime->diff($this->__endTime);
    }

    public function calculateDuration(VSAttendanceEntity $attendance) {
        $startTime = $this->__startTime;
        if($startTime->isEarlier($attendance->checkInTime())) $startTime = $attendance->checkInTime();

        $endTime = $this->__endTime;
        if($endTime->isLater($attendance->checkOutTime())) $endTime = $attendance->checkOutTime();

        return $startTime->diff($endTime);
    }

    public function isInSession(VSAttendanceEntity $attendance)
    {
        if ($attendance->checkInTime()->isLater($this->__endTime) ||
            $attendance->checkOutTime()->isEarlier($this->__startTime)) {
            return false;
        }

        return true;
    }

    public function setDate($year, $month, $day)
    {
        $this->__startTime->setDate($year, $month, $day);
        $this->__endTime->setDate($year, $month, $day);

        return $this;
    }

    public function init($data = [], $fieldPrefix = '')
    {
        parent::init($data, $fieldPrefix);

        if (!empty($this->getStartTime())) {
            $this->__startTime = VSDateTime::createFromFormat('H:i:s', $this->getStartTime());
        }

        if (!empty($this->getEndTime())) {
            $this->__endTime = VSDateTime::createFromFormat('H:i:s', $this->getEndTime());
        }

        return $this;
    }
}
