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

require_once __DIR__ . DS . 'VSAttendance' . PHP_EXT;
require_once __DIR__ . DS . 'VSAttendanceHandler' . PHP_EXT;

class VSAttendanceBackendController extends VSControllerERP
{
    private static $__instance = null;
    public $user               = null;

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
        $this->user  = VSAdmin::getAuthenticated();
    }

    public function postReport()
    {
        try {
            $inputMonth = $this->request->post('month');
            if (!empty($inputMonth)) {
                $dt = VSDateTime::createFromFormat('m/Y', $inputMonth);
            } else {
                $dt = VSDateTime::create();
            }

            $userId = $this->request->post('user_id');
            if (!$this->user->hasPermission('attendance/report/manage')) {
                $userId = $this->user->getId();
            }

            $modelReport = VSModel::load($this->model, 'Report');
            $report      = $modelReport->generateByUserId($userId, $dt);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('attendance/report');
    }

    public function report()
    {
        $modelReport = VSModel::load($this->model, 'Report');
        $reports     = $modelReport->getAll();

        // Trick for auto paging
        $this->model = $modelReport;
        $this->view->render('Attendance/report', [
            'reports' => $reports,
        ]);
    }

    public function postWorkhours()
    {
        $data = $this->request->post();

        try {
            $modelWorkhour = VSModel::load($this->model, 'Workhour');
            $modelWorkhour->start();
            $modelWorkhour->save($data);
            $modelWorkhour->end();

            VSAlert::setSuccess(
                $this->lang->t('attendance_workhour_save_success', 'Thời gian làm việc đã được thiết lập thành công')
            );
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('attendance/workhours');
    }

    public function workhours()
    {
        $modelWorkhour = VSModel::load($this->model, 'Workhour');
        $workhours     = $modelWorkhour->getCurrent();

        $this->view->render('Attendance/workhours', [
            'workhours' => $workhours,
        ]);
    }

    public function postAddAttend()
    {
        $data = $this->validate->run($this->request->post(), array(
            'user_id' => 'required', // Just make sure, it's already filled by dropdown
            'note'    => 'required|min_len,10',
        ), false);

        $errors = $this->validate->getErrors($this);

        $clientLanIp = $this->request->post('client_lan_ip');
        $ipCheck     = $this->validate->isValid(['client_lan_ip' => $clientLanIp], ['client_lan_ip' => 'valid_ip']);
        if (true !== $ipCheck) {
            $errors[] = $this->lang->t('attendance_add_attend_invalid', 'Dữ liệu điểm danh không hợp lệ. Vui lòng liên hệ người quản trị.');
        }

        if (empty($errors)) {
            try {
                $this->model->start();
                $attendance = $this->model->additionalAttend($data);
                $this->model->end();

                if ($attendance->isCheckIn()) {
                    $text = 'Check in';
                    $time = $attendance->checkInTime();
                } else {
                    $text = 'Check out';
                    $time = $attendance->checkOutTime();
                }

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('attendance_add_attending_success', 'Bạn đã <b>%s</b> cho thời điểm <b>%s</b>!'),
                    $text, $time->format('d/m/Y H:i')
                ));

                if ($attendance->getStatus() == 0) {
                    VSAlert::setInfo(VSString::format(
                        $this->lang->t('attendance_add_awaiting_approve', '<b><u>Lưu ý</u>:</b> <b>%s</b> của bạn đang chờ xét duyệt.'),
                        $text
                    ));
                }
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
        }

        VSRedirect::to('attendance/index');
    }

    public function changeStatus()
    {
        $attendanceId = $this->request->vs(2);

        try {
            $attendance = $this->model->getItem($attendanceId);

            $status = $attendance->getStatus() ? 0 : 1;
            $this->model->updateField($attendance->getId(), 'status', $status);

            $actionText = 'Check out';
            if (empty($attendance->getEndTime())) {
                $actionText = 'Check in';
            }

            if (empty($status)) {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('attendance_status_disapprove_success', '%s của <b>%s</b> đã được chuyển sang trạng thái chờ duyệt!'),
                    $actionText, $attendance->user()->getFirstName() . ' ' . $attendance->user()->getLastName()
                ));
            } else {
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('attendance_status_approve_success', '%s của <b>%s</b> đã được duyệt thành công!'),
                    $actionText, $attendance->user()->getFirstName() . ' ' . $attendance->user()->getLastName()
                ));
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('attendance/all');
    }

    public function postAll()
    {
        $dateRange = $this->request->post('date');
        $dates     = VSString::explode($dateRange, ' - ');
        $dtStart   = VSDateTime::createFromFormat('d-m-Y', $dates[0]);
        $dtEnd     = VSDateTime::createFromFormat('d-m-Y', $dates[1]);

        $path = 'attendance/all&start_date=' . $dtStart->format('Y-m-d') .
        '&end_date=' . $dtEnd->format('Y-m-d');

        $userId = $this->request->post('user_id');
        if (!empty($userId)) {
            $path .= '&user_id=' . $userId;
        }

        $status = $this->request->post('status');
        if ($status != -1) {
            $path .= '&status=' . $status;
        }

        VSRedirect::to($path);
    }

    public function all()
    {
        $filters = $this->request->get();

        $user = null;
        try {
            // Set date time range
            $startDate = $this->request->get('start_date');
            if (empty($startDate)) {
                // Start time should be beginning time of current month by default
                $dtStart = VSDateTime::startOfMonth();
            } else {
                $dtStart = VSDateTime::createFromFormat(VSDateTime::DB_DATE, $startDate);
            }

            $endDate = $this->request->get('end_date');
            if (empty($endDate)) {
                // End time should be the current time by default
                $dtEnd = VSDateTime::create();
            } else {
                $dtEnd = VSDateTime::createFromFormat(VSDateTime::DB_DATE, $endDate);
            }

            $filters['dt_start'] = $dtStart;
            $filters['dt_end']   = $dtEnd;

            $attendances = $this->model->getAll($filters);

            if (!empty($filters['user_id'])) {
                $modelUser = VSModel::load('Admin');
                $user      = $modelUser->getItem($filters['user_id']);
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        // $handler = VSAttendanceHandler::getInstance();
        // $totalHours = $handler->calculateTotalHours($dtStart, $dtEnd);

        $this->view->render('Attendance/list', array(
            'startTime'   => $dtStart,
            'endTime'     => $dtEnd,
            'attendances' => $attendances,
            'user'        => $user,
        ));
    }

    public function postAttend()
    {
        VSJson::process(function () {
            $data = $this->request->post();

            $attendance = $this->model->attend($data);

            $result['html'] = $this->view->render('Attendance/attend.message', array(
                'attendance' => $attendance,
            ), false);

            return $result;
        });
    }

    public function panel()
    {
        VSJson::process(function () {
            $attendance = $this->model->getTodayAttending();

            $result['html'] = $this->view->render('Attendance/panel', array(
                'attendanceHandler' => VSAttendanceHandler::getInstance(),
                'attendance'        => $attendance,
            ), false);

            return $result;
        });
    }

    public function index()
    {
        $attendance    = null;
        $attendanceSid = false;
        // Get URL setting for internal validation api
        $apiURL = VSSetting::s('attendance_validate_api_url', 'http://localapi.tony.com/');

        try {
            $attendance = $this->model->getTodayAttending();
            // Intilize session for validation
            $modelAttendanceId = VSModel::load($this->model, 'ValidInternalId');
            $attendanceSid     = $modelAttendanceId->init();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->make([
            // 'attendanceHandler' => VSAttendanceHandler::getInstance(),
            'attendance'    => $attendance,
            'apiURL'        => $apiURL,
            'attendanceSid' => $attendanceSid
        ]);
    }
}
