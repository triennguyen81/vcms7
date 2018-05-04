<?php
/**
 * Class VSAttendanceWorkhourEntity
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @since VCMS 7.5, Attendance 1.0.1
 */

class VSAttendanceWorkhourEntity extends VSEntity {
    private $__startTime = null;
    private $__endTime = null;

    public function init($data = [], $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        if(!empty($this->getStartTime())) $this->__startTime = VSDateTime::createFromFormat('H:i:s', $this->getStartTime());
        if(!empty($this->getEndTime())) $this->__endTime = VSDateTime::createFromFormat('H:i:s', $this->getEndTime());

        return $this;
    }
}
