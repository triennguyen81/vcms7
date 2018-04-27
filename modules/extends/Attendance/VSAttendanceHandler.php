<?php
/**
 * Class VSAttendanceHandler
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceHandler {
    private static $__instance = null;
    private $__ipAddresses = array();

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

    private function __construct() {
        $settingIps = VSSetting::s('attendance_allowed_ips', '');
        $this->__ipAddresses = VSArray::removeNull(VSString::explode($settingIps,PHP_EOL));
    }
}
