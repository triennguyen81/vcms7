<?php
/**
 * Class VSAttendanceHandler
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceHandler {
    private static $__instance = null;
    private $__ipAddresses = [];
    private $__workhours = [];

    public function calculateHoursOfMonth(VSDateTime $dt) {
        $dtStart = VSDateTime::startOfMonth($dt->format('Y-m'));
        $dtEnd = VSDateTime::lastDayOfMonth($dt->format('Y-m'));

        return $this->calculateTotalHours($dtStart, $dtEnd);
    }

    public function calculateTotalHours(VSDateTime $dtStart, VSDateTime $dtEnd) {
        $date = clone $dtStart;
        $duration = VSDateTimeInterval::create();
        while(!$date->isLater($dtEnd)) {
            $weekdayNumber = $date->format('N');

            if(isset($this->__workhours[$weekdayNumber])) {
                foreach($this->__workhours[$weekdayNumber] as $session) {
                    $duration->add($session->sessionDuration());
                }
            }

            $date->addDay(1);
        }

        $duration->shiftToHours();

        return $duration;
    }

    public function calculateDuration(VSAttendanceEntity $attendance) {
        $duration = VSDateTimeInterval::create();

        if(empty($attendance->getStartTime()) || empty($attendance->getEndTime())
        || $attendance->getStatus() == 0) {
            return $duration;
        }

        $checkinTime = $attendance->checkInTime();
        // $checkoutTime = $attendance->checkOutTime();
        $weekdayNumber = $checkinTime->format('N');

        if(!isset($this->__workhours[$weekdayNumber])) return $duration;

        foreach($this->__workhours[$weekdayNumber] as $workhour) {
            $workhour->setDate($checkinTime->getYear(), $checkinTime->getMonth(), $checkinTime->getDay());
            if(!$workhour->isInSession($attendance)) continue;

            $duration->add($workhour->calculateDuration($attendance));
        }

        return $duration;
    }

    /**
     * Check if current user have valid attend.
     * Some company not allow outside check in/out.
     * @return boolean
     */
    public function isInternalAttend() {
        $modelAttendance = VSModel::load('Attendance');
        $modelAttendanceId = VSModel::load($modelAttendance, 'ValidInternalId');
        $attendanceSid = $modelAttendanceId->getBySid(VSSession::id());

        if(false === $attendanceSid || 0 == $attendanceSid->getStatus()) return false;

        return true;
        // if(empty($this->__ipAddresses) || !is_array($this->__ipAddresses)) return true;
        //
        // $ipAddress = VSSystem::ipAddress();
        // return in_array($ipAddress, $this->__ipAddresses);
    }

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __loadWorkhours() {
        $modelAttendance = VSModel::load('Attendance');
        $modelWorkhour = VSModel::load($modelAttendance,'Workhour');
        $workhours = $modelWorkhour->getCurrent();

        foreach($workhours as $workhour) {
            $this->__workhours[$workhour->getWeekday()][] = $workhour;
        }
    }

    private function __construct() {
        $settingIps = VSSetting::s('attendance_allowed_ips', '');
        $this->__ipAddresses = VSArray::removeNull(VSString::explode($settingIps,PHP_EOL));

        $this->__loadWorkhours();
    }
}
