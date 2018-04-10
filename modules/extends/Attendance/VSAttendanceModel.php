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

class VSAttendanceModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'attendances';
     protected $_primaryKey     = 'attendances_id';
     protected $_fieldPrefix    = 'attendances_';

     protected $_tableUser = TABLE_PREFIX.'admin';
     protected $_prefixUser = 'admin_';

     public $modelAdmin = null;

     /**
      * Overwrite method of VSModelBackend::getItem().
      * @param  integer $attendanceId
      * @param  boolean $reload
      * @return VSAttendanceEntity
      */
     public function getItem($attendanceId = 0, $reload = false) {
         $attendance = parent::getItem($attendanceId);
         $user = $this->modelAdmin->getItem($attendance->getUserId());
         $attendance->setUser($user);

         return $attendance;
     }

     /**
      * Get today attending of current logged in user.
      * @return VSAttendanceEntity
      */
     public function getTodayAttending() {
         $currentTime = VSDateTime::create();

         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'user_id = '.$this->admin->getId().'
            AND DATE('.$this->_fieldPrefix.'start_time) = '.$this->doQuote($currentTime->format(VSDateTime::DB_DATE)).'
            ORDER BY '.$this->_primaryKey.' DESC LIMIT 0, 1';
         $data = $this->query($sql);

         if(empty($data)) return false;

         $attendance = $this->parseEntity(VSArray::first($data));
         if(!empty($attendance->getEndTime())) return false;

         return $attendance;
     }

     /**
      * Attending process. If user has checked in do check out, otherwise check in.
      */
     public function attend($data = array()) {
         if(empty($data['client_lan_ip']))  {
             throw new VSException(__METHOD__.' - Client LAN IP is empty');
         }

         $clientLANIP = $data['client_lan_ip'];
         // Get current time
         $currentTime = VSDateTime::create();

         $attendance = $this->getTodayAttending();

         $attendanceHanlder = VSAttendanceHandler::getInstance();

         $note = '';

         if(!empty($data['note'])) $note = $data['note'];

         $status = 0;
         if($attendanceHanlder->isInternalAttend()) $status = 1;
         // Checkin process
         if(false === $attendance) {
             $dataCheckIn = array(
                 'creator_id' => $this->_getCreatorId(),
                 'user_id' => $this->_getCreatorId(),
                 'start_time' => $currentTime->format(VSDateTime::DB_DATETIME),
                 'checkin_ip' => VSSystem::ipAddress(),
                 'checkin_lan_ip' => $clientLANIP,
                 'checkin_note' => $note,
                 'status' => $status,
             );

             $attendanceId = $this->add($dataCheckIn);
             $attendance = $this->getItem($attendanceId);

             return $attendance;
         }

         $endTime = $currentTime->format(VSDateTime::DB_DATETIME);
         $dataCheckOut = array(
             'end_time' => $endTime,
             'checkout_ip' => VSSystem::ipAddress(),
             'checkout_lan_ip' => $clientLANIP,
             'checkout_note' => $note,
             'status' => $status
         );

         $this->edit($attendance->getId(), $dataCheckOut);

         $attendance->setEndTime($endTime);

         return $attendance;
     }

     public function getAll($filters = array())
     {
         $sql = 'SELECT * FROM '.$this->_tableName.' a
            LEFT JOIN '.$this->_tableUser.' u
                ON u.'.$this->_prefixUser.'id = a.'.$this->_fieldPrefix.'user_id';

         $conditions = [];
         if(!$this->admin->hasPermission('attendance/manage')) {
             $conditions[] = 'a.'.$this->_fieldPrefix.'user_id = '.$this->admin->getId();
         }

         if(isset($filters['dt_start'])) {
             if($filters['dt_start'] instanceof VSDateTime) {
                 $dtStart = $filters['dt_start'];
                 $conditions[] = 'a.'.$this->_fieldPrefix.'start_time >= '.$this->doQuote($dtStart->format(VSDateTime::DB_DATETIME));
             }
         }

         if(isset($filters['dt_end'])) {
             if($filters['dt_end'] instanceof VSDateTime) {
                 $dtEnd = $filters['dt_end'];
                 $conditions[] = 'a.'.$this->_fieldPrefix.'end_time <= '.$this->doQuote($dtEnd->format(VSDateTime::DB_DATETIME));
             }
         }

         if(isset($filters['status'])) {
             $conditions[] = 'a.'.$this->_fieldPrefix.'status = '.intval($filters['status']);
         }
         
         if(!empty($conditions)) {
            $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
         }

         $order = ' ORDER BY '.$this->_fieldPrefix.'start_time DESC';
         $sql .= $order;

         $data = $this->getPagingByCustomSQL($sql, null, true);

         $attendances = [];
         foreach($data as $row) {
             $attendance = $this->parseEntity($row);
             $user = $this->modelAdmin->parseEntity($row);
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
         $this->_entity = VSEntity::getInstance()->load($this);
         $this->admin = VSAdmin::getAuthenticated();
         $this->modelAdmin = VSModel::load('Admin');
     }
}
