<?php
/**
 * Class VSAttendanceEntity
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceEntity extends VSEntity {
    private $__user = null;

    public function user() {
        return $this->__user;
    }

    public function setUser(VSAdminEntity $user) {
        $this->__user = $user;
        return $this;
    }
}
