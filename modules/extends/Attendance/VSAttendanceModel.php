<?php
/**
 * Class VSAttendanceModel
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'attendances';
     protected $_primaryKey     = 'attendances_id';
     protected $_fieldPrefix    = 'attendances_';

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
         // Get current time
         $currentTime = VSDateTime::create();

         $attendance = $this->getTodayAttending();

         $attendanceHanlder = VSAttendanceHandler::getInstance();

         $note = '';
         if(!empty($data['note'])) $note = $data['note'];

         $status = 0;
         if($attendanceHanlder->isValidAttend()) $status = 1;
         // Checkin process
         if(false === $attendance) {
             $dataCheckIn = array(
                 'creator_id' => $this->_getCreatorId(),
                 'user_id' => $this->_getCreatorId(),
                 'start_time' => $currentTime->format(VSDateTime::DB_DATETIME),
                 'ip_address' => VSSystem::ipAddress(),
                 'checkin_note' => $note,
                 'status' => $status,
             );

             $attendanceId = $this->add($dataCheckIn);
             $attendance = $this->getItem($attendanceId);

             return $attendance;
         }

         $dataCheckOut = array(
             'end_time' => $currentTime->format(VSDateTime::DB_DATETIME),
             'checkount_note' => $data['note'];
             'status' => $status
         );

         $this->edit($attendance->getId(), $dataCheckOut);

         $attendance->setEndTime($endTime);

         return $attendance;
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
     }

     public function getAll($active = false)
     {
         // $elements = array();
         // $where    = array($this->_fieldPrefix . '' => );
         // if ($active) {
         //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         // }
         // $elements['where'] = $where;
         // $elements['pagesize'] = ;
         //
         // $data     = $this->getPaging($elements);
         // $items = array();
         // foreach ($data as $k => $v) {
         //     $item                     = clone $this->_entity->init($v);
         //     $items[$item->getId()] = $item;
         // }
         //
         // $this->_items = array_merge($items, $this->_items);
         //
         // return $items;
     }
}
