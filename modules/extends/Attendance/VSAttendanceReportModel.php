<?php
/**
 * Class VSAttendanceReportModel
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSAttendanceReportModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'attendance_reports';
     protected $_primaryKey     = 'attendance_reports_id';
     protected $_fieldPrefix    = 'attendance_reports_';

     protected $_tableUser = TABLE_PREFIX.'admin';
     protected $_prefixUser = 'admin_';

     public $modelAdmin = null;
     public $admin = null;
     //protected $_multipleCategory = true;

     public function getUserReport($user, $month) {
         $data = $this->get([],[
             $this->_fieldPrefix.'user_id' => $user->getId(),
             $this->_fieldPrefix.'month' => $month->format(VSDateTime::DB_DATE)
         ]);

         if(empty($data)) return false;

         return $this->parseEntity(VSArray::current($data));
     }

     public function buildReportData(VSAdminEntity $user, VSDateTime $month) {
         $handler = VSAttendanceHandler::getInstance();
         $baseHours = $handler->calculateHoursOfMonth($month);

         $modelAttendance = VSModel::load('Attendance');
         $attendances = $modelAttendance->getValidByMonthOfUser($user, $month);

         $totalWorkhours = VSDateTimeInterval::create();
         foreach($attendances as $attendance) {
             $totalWorkhours->add($handler->calculateDuration($attendance));
         }

         $data = [
             'user_id' => $user->getId(),
             'month' => $month->format(VSDateTime::DB_DATE),
             'base_minutes' => $baseHours->toMinutes(),
             'work_minutes' => $totalWorkhours->toMinutes(),
             'allowance_minutes' => 0,
             'salary_per_hour' => 0
         ];

         return $data;
     }

     public function generateByUserId($userId, VSDateTime $dt) {
         $month = VSDateTime::startOfMonth($dt->format('Y-m'));

         $modelUser = VSModel::load('Admin');
         $user = $modelUser->getItem($userId);

         $dataReport = $this->buildReportData($user, $month);

         $report = $this->getUserReport($user, $month);
         if(false === $report) {
             $reportId = $this->add($dataReport);
             return $this->getItem($reportId);
         }

         return $this->edit($report->getId(), $dataReport);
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

         $this->modelAdmin = VSModel::load('Admin');
         $this->admin = VSAdmin::getAuthenticated();
     }

     public function getAll($active = false)
     {
         $sql = 'SELECT * FROM ' . $this->_tableName . ' r
             LEFT JOIN ' . $this->_tableUser . ' u
                 ON u.' . $this->_prefixUser . 'id = r.' . $this->_fieldPrefix . 'user_id';

         $conditions = [];
         if (!$this->admin->hasPermission('attendance/report/manage')) {
             $conditions[] = 'r.' . $this->_fieldPrefix . 'user_id = ' . $this->admin->getId();
         } elseif(isset($filters['user_id'])) {
             $conditions[] = 'r.' . $this->_fieldPrefix . 'user_id = ' . intval($filters['user_id']);
         }

         if (!empty($conditions)) {
             $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
         }

         $order = ' ORDER BY ' . $this->_fieldPrefix . 'month DESC';
         $sql .= $order;

         if(empty($filters['all']))
             $data = $this->getPagingByCustomSQL($sql, null, true);
         else {
             $data = $this->query($sql);
         }

         $reports = [];
         foreach ($data as $row) {
             $report = $this->parseEntity($row);
             $user       = $this->modelAdmin->parseEntity($row);
             $report->setUser($user);

             $reports[$report->getId()] = $report;
         }

         return $reports;
     }
}
