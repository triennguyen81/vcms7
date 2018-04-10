<?php
/**
 * Class VSAttendanceBackendController
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

    public function changeStatus() {
        $attendanceId = $this->request->vs(2);

        try {
            $attendance = $this->model->getItem($attendanceId);

            $status = $attendance->getStatus()?0:1;
            $this->model->updateField($attendance->getId(), 'status', $status);

            $actionText = 'Check out';
            if(empty($attendance->getEndTime())) {
                $actionText = 'Check in';
            }

            if(empty($status)) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('attendance_status_disapprove_success', '%s của <b>%s</b> đã được chuyển sang trạng thái chờ duyệt!'),
                    $actionText, $attendance->user()->getFirstName().' '.$attendance->user()->getLastName()
                ));
            }
            else {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('attendance_status_approve_success', '%s của <b>%s</b> đã được duyệt thành công!'),
                    $actionText, $attendance->user()->getFirstName().' '.$attendance->user()->getLastName()
                ));
            }
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('attendance/list');
    }

    public function all() {
        $attendances = $this->model->getAll();

        $this->view->render('Attendance/list', array(
            'attendances' => $attendances
        ));
    }

    public function postAttend() {
        VSJson::process(function() {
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
                'attendanceHandler' => VSAttendanceHandler::getInstance(),
                'attendance' => $attendance
            ), false);

            return $result;
        });
    }

    public function index() {
        $attendance = null;
        $attendanceSid = false;
        // Get URL setting for internal validation api
        $apiURL = VSSetting::s('attendance_validate_api_url', 'http://localapi.tony.com/');

        try {
            $attendance = $this->model->getTodayAttending();
            // Intilize session for validation
            $modelAttendanceId = VSModel::load($this->model, 'ValidInternalId');
            $attendanceSid = $modelAttendanceId->init();
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->make([
            // 'attendanceHandler' => VSAttendanceHandler::getInstance(),
            'attendance' => $attendance,
            'apiURL' => $apiURL,
            'attendanceSid' => $attendanceSid
        ]);
    }
}
