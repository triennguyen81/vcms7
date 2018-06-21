<?php
/**
 * Class VSAttendanceModel
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'attendances';
    protected $_primaryKey     = 'attendances_id';
    protected $_fieldPrefix    = 'attendances_';

    protected $_tableUser  = TABLE_PREFIX . 'admin';
    protected $_prefixUser = 'admin_';

    public $modelAdmin = null;

    /**
     * Overwrite method of VSModelBackend::getItem().
     * @param  integer $attendanceId
     * @param  boolean $reload
     * @return VSAttendanceEntity
     */
    public function getItem($attendanceId = 0, $reload = false)
    {
        $attendance = parent::getItem($attendanceId);
        $user       = $this->modelAdmin->getItem($attendance->getUserId());
        $attendance->setUser($user);

        return $attendance;
    }

    /**
     * Get today attending of current logged in user.
     * @param VSAdminEntity $user - Specified user to get his/her attending.
     * @return VSAttendanceEntity
     */
    public function getTodayAttending()
    {
        $currentTime = VSDateTime::create();

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'user_id = ' . $this->admin->getId() . '
            AND DATE(' . $this->_fieldPrefix . 'start_time) = ' . $this->doQuote($currentTime->format(VSDateTime::DB_DATE)) . '
            ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 0, 1';
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $attendance = $this->parseEntity(VSArray::first($data));

        if (!empty($attendance->getEndTime())) {
            return false;
        }

        return $attendance;
    }

    /**
     * Get attending of an user by specified date.
     * @param  VSAdminEntity $user - Specified user to get attending.
     * @param  VSDateTime $date - Sepcified date to get attending. If not specified, it will get today one.
     * @return array - List of attendance by specified date.
     */
    public function getCheckInByDate(VSAdminEntity $user = null, VSDateTime $date = null)
    {
        if (null === $date) {
            $date = VSDateTime::create();
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'user_id = ' . $user->getId() . '
                AND DATE(' . $this->_fieldPrefix . 'start_time) = ' . $this->doQuote($date->format(VSDateTime::DB_DATE)) . '
                AND '.$this->_fieldPrefix.'start_time <= '.$this->doQuote($date->format(VSDateTime::DB_DATETIME)).'
                AND '.$this->_fieldPrefix.'end_time IS NULL
            ORDER BY ' . $this->_fieldPrefix . 'start_time';
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $attendances = $this->parseEntities($data);

        return $attendances;
    }

    public function additionalAttend($data = [])
    {
        if (empty($data['client_lan_ip'])) {
            throw new VSException(__METHOD__ . ' - Client LAN IP is empty');
        }

        $clientLANIP = $data['client_lan_ip'];
        // Get attending user
        $user = $this->modelAdmin->getItem($data['user_id']);
        // Get current time
        if (empty($data['time'])) {
            $time = VSDateTime::create();
        } else {
            $time = VSDateTime::createFromFormat('d/m/Y H:i', $data['time']);
        }

        $note = '';
        if (!empty($data['note'])) {
            $note = $data['note'];
        }

        // Status should be pendding if user has no manage permission
        $status = 0;
        if ($this->admin->hasPermission('attendance/manage')) {
            $status = 1;
        }
        // For checking in
        if ($data['type'] == VSAttendance::CHECK_IN) {
            $count = $this->count('
                ((' . $this->_fieldPrefix . 'end_time IS NULL
                    AND DATE(' . $this->_fieldPrefix . 'start_time) = ' . $this->doQuote($time->format(VSDateTime::DB_DATE)) . ')
                OR (' . $this->_fieldPrefix . 'end_time IS NOT NULL
                    AND ' . $this->_fieldPrefix . 'start_time <= ' . $this->doQuote($time->format(VSDateTime::DB_DATETIME)) . '
                    AND ' . $this->_fieldPrefix . 'end_time >= ' . $this->doQuote($time->format(VSDateTime::DB_DATETIME)) . '))
                AND ' . $this->_fieldPrefix . 'user_id = ' . $user->getId()
            );

            if ($count > 0) {
                throw new VSException(
                    'Dữ liệu điểm danh vào thời điểm bạn chọn đã tồn tại',
                    'attendance_add_attending_existed'
                );
            }

            // Checking in
            $dataCheckIn = array(
                'creator_id'     => $this->_getCreatorId(),
                'user_id'        => $user->getId(), // In this case creator and user maybe difference
                'start_time'     => $time->format(VSDateTime::DB_DATETIME),
                'checkin_ip'     => VSSystem::ipAddress(),
                'checkin_lan_ip' => $clientLANIP,
                'checkin_note'   => $note,
                'status'         => $status,
            );

            $attendanceId = $this->add($dataCheckIn);
            $attendance   = $this->getItem($attendanceId);
        } else { // Checking out type
            $attendances = $this->getCheckInByDate($user, $time);
            if(false === $attendances) {
                VSAlert::setInfo(
                    $this->lang->t('attendance_add_attending_checkin_info','Bạn cần phải <b>Check in</b> trước khi <b>Check out</b> trong cùng một ngày.')
                );

                throw new VSException(
                    'Chưa có thủ tục <b>Check in</b> cho ngày mà bạn cần <b>Check out</b>',
                    'attendance_add_attending_not_checkin'
                );
            }

            $attendance = VSArray::first($attendances);
            $endTime      = $time->format(VSDateTime::DB_DATETIME);
            $dataCheckOut = array(
                'end_time'        => $endTime,
                'checkout_ip'     => VSSystem::ipAddress(),
                'checkout_lan_ip' => $clientLANIP,
                'checkout_note'   => $note,
                'status'          => $status,
            );

            $this->edit($attendance->getId(), $dataCheckOut);

            $attendance->setEndTime($endTime);
        }

        return $attendance;
    }

    /**
     * Attending process. If user has checked in do check out, otherwise check in.
     */
    public function attend($data = array())
    {
        if (empty($data['client_lan_ip'])) {
            throw new VSException(__METHOD__ . ' - Client LAN IP is empty');
        }

        $clientLANIP = $data['client_lan_ip'];
        // Get current time
        $currentTime = VSDateTime::create();

        $attendance = $this->getTodayAttending();

        $attendanceHanlder = VSAttendanceHandler::getInstance();

        $note = '';

        if (!empty($data['note'])) {
            $note = $data['note'];
        }

        $status = 0;
        if ($attendanceHanlder->isInternalAttend()) {
            $status = 1;
        }

        // Checkin process
        if (false === $attendance) {
            $dataCheckIn = array(
                'creator_id'     => $this->_getCreatorId(),
                'user_id'        => $this->_getCreatorId(),
                'start_time'     => $currentTime->format(VSDateTime::DB_DATETIME),
                'checkin_ip'     => VSSystem::ipAddress(),
                'checkin_lan_ip' => $clientLANIP,
                'checkin_note'   => $note,
                'status'         => $status,
            );

            $attendanceId = $this->add($dataCheckIn);
            $attendance   = $this->getItem($attendanceId);

            return $attendance;
        }

        $endTime      = $currentTime->format(VSDateTime::DB_DATETIME);
        $dataCheckOut = array(
            'end_time'        => $endTime,
            'checkout_ip'     => VSSystem::ipAddress(),
            'checkout_lan_ip' => $clientLANIP,
            'checkout_note'   => $note,
            'status'          => $status,
        );

        $this->edit($attendance->getId(), $dataCheckOut);

        $attendance->setEndTime($endTime);

        return $attendance;
    }

    public function getValidByMonthOfUser(VSAdminEntity $user, VSDateTime $month) {
        $filters = [
            'user_id' => $user->getId(),
            'dt_start' => VSDateTime::startOfMonth($month->format('Y-m')),
            'dt_end' => VSDateTime::lastDayOfMonth($month->format('Y-m')),
            'all' => true,
            'status' => 1
        ];

        return $this->getAll($filters);
    }

    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableUser . ' u
                ON u.' . $this->_prefixUser . 'id = a.' . $this->_fieldPrefix . 'user_id';

        $conditions = [];
        if (!$this->admin->hasPermission('attendance/manage')) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'user_id = ' . $this->admin->getId();
        } elseif(isset($filters['user_id'])) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'user_id = ' . intval($filters['user_id']);
        }

        if (isset($filters['dt_start'])) {
            if ($filters['dt_start'] instanceof VSDateTime) {
                $dtStart      = $filters['dt_start'];
                $conditions[] = 'DATE(a.' . $this->_fieldPrefix . 'start_time) >= ' . $this->doQuote($dtStart->format(VSDateTime::DB_DATE));
            }
        }

        if (isset($filters['dt_end'])) {
            if ($filters['dt_end'] instanceof VSDateTime) {
                $dtEnd        = $filters['dt_end'];
                $conditions[] = 'DATE(a.' . $this->_fieldPrefix . 'start_time) <= ' . $this->doQuote($dtEnd->format(VSDateTime::DB_DATE));
            }
        }

        if (isset($filters['status'])) {
            $conditions[] = 'a.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $order = ' ORDER BY ' . $this->_fieldPrefix . 'start_time DESC';
        $sql .= $order;

        if(empty($filters['all']))
            $data = $this->getPagingByCustomSQL($sql, null, true);
        else {
            $data = $this->query($sql);
        }

        $attendances = [];
        foreach ($data as $row) {
            $attendance = $this->parseEntity($row);
            $user       = $this->modelAdmin->parseEntity($row);
            $attendance->setUser($user);

            $attendances[$attendance->getId()] = $attendance;
        }

        return $attendances;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->admin      = VSAdmin::getAuthenticated();
        $this->modelAdmin = VSModel::load('Admin');
    }
}
