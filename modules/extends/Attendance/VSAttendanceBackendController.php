<?php
/**
 * Class VSAttendanceBackendController
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, 1.0
 */

require_once __DIR__.DS.'VSAttendanceHandler'.PHP_EXT;

class VSAttendanceBackendController extends VSControllerERP {
    private static $__instance = null;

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

    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::load($this);
    }

    public function postAttend() {
        VSJson::process(function() {
            $isCheckedIn = true;

            $data = $this->request->post();

            $attendance = $this->model->attend($data);

            $result['html'] = $this->view->render('Attendance/attend.message', array(
                'attendance' => $attendance
            ), false);

            return $result;
        });
    }

    public function panel() {
        VSJson::process(function() {
            $attendance = $this->model->getTodayAttending();

            $result['html'] = $this->view->render('Attendance/panel', array(
                'attendance' => $attendance
            ), false);

            return $result;
        });
    }

    public function index() {
        $attendance = $this->model->getTodayAttending();

        $this->view->make(array(
            'attendanceHandler' => VSAttendanceHandler::getInstance(),
            'attendance' => $attendance
        ));
    }
}
