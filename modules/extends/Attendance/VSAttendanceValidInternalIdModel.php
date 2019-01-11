<?php
/**
 * Class VSAttendanceValidInternalIdModel
 * @category Library
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attendance 1.0
 */

class VSAttendanceValidInternalIdModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'attendance_valid_internal_ids';
     protected $_primaryKey     = 'attendance_valid_internal_ids_id';
     protected $_fieldPrefix    = 'attendance_valid_internal_ids_';
     //protected $_multipleCategory = true;

     /**
      * Initialize the session of current user
      * @return VSEntity - Session object or FALSE if session is invalid
      */
     public function init() {
         // Deleting all session of current user
         $userId = $this->_getCreatorId();
         $this->massDelete([ $this->_fieldPrefix.'user_id' => $userId]);
         // There might be same session but different user
         $sid = $this->getBySid(VSSession::id());
         if(false !== $sid) {
             VSAlert::setInfo(
                 $this->lang->t('attendance_invalid_session_info', 'Khả năng máy tính bạn đã từng đăng nhập tài khoản khác.')
             );

             throw new VSException('Session của bạn không hợp lệ để tiến hành điểm danh', 'attendance_invalid_session');
         }

         // Adding new session
         $data = [
             'user_id' => $userId,
             'sid' => VSSession::id(),
             'status' => 0
         ];

         $id = parent::add($data);

         return parent::getItem($id);
     }

     /**
      * Get validation internal id record.
      * @param  string $sid
      * @return VSAttendanceValidInternalIdEntity
      */
     public function getBySid($sid = '') {
         if(empty($sid)) return false;

         $data = $this->first([],[
             $this->_fieldPrefix.'sid' => $sid
         ]);

         if(empty($data)) return false;

         return $this->parseEntity($data);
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
     }

     // public function getAll($active = false)
     // {
     //     $elements = array();
     //     $where    = array($this->_fieldPrefix . '' => );
     //     if ($active) {
     //         $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
     //     }
     //     $elements['where'] = $where;
     //     $elements['pagesize'] = ;
     //
     //     $data     = $this->getPagingData($elements);
     //     $items = array();
     //     foreach ($data as $k => $v) {
     //         $item                     = clone $this->_entity->init($v);
     //         $items[$item->getId()] = $item;
     //     }
     //
     //     $this->_items = array_merge($items, $this->_items);
     //
     //     return $items;
     // }
}
