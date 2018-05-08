<?php
/**
 * Class VSAttendanceInstall
 * @category Module
 * @package Attendance
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.2
 * @since VCMS 7.5, Attendance 1.0
 */

 class VSAttendanceInstall extends VSInstaller implements VSInstallerInterface
 {
     private static $__instance = null;

     /**
      * GetInstance
      * @return $__instance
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
         // These must be declared, the latest info of module
         $this->_setTitle('Chấm công');
         $this->_setDescription('Module quản lý chấm công và Check in/Check out nhân viên.');
         $this->_setClass($this);
         $this->_setVersion('1.0.2'); // Declare current version of module, this should be version of module source code package
         $this->_setCMSVersion('7.5'); // Compatible version of CMS
         $this->_setDependencies(array('Admin'));
         parent::__construct();
     }

     public function init()
     {
         // Adding menu
         $this->addMenu('Chấm công', 'attendance')->setIcon('user-plus')
             ->addMenu('Check in/Check out', 'attendance/index')->setIcon('user-plus')
             ->addMenu('Danh sách nhân viên', 'attendance/all')->setIcon('users')
             ->addMenu('Giờ làm việc','attendance/workhours')->setIcon('clock')
             ->addMenu('Tổng kết','attendance/report')->setIcon('address-card')
             ;
         // Adding settings

         // Table schema
         $this->_installerData->addVersion('1.0')
             ->addTable('attendances')->setPrimaryKey('id')->setInt(11)->unsigned()
                 ->addColumn('creator_id')->setInt(11)->unsigned()->notNull()->addComment('Id người tạo')
                 ->addColumn('user_id')->setInt(11)->unsigned()->notNull()->addComment('Id người điểm danh')
                 ->addColumn('start_time')->setDateTime()->addComment('Thời gian Check in')
                 ->addColumn('end_time')->setDateTime()->addComment('Thời gian Check out')
                 ->addColumn('checkin_note')->setVarchar(255)->addComment('Ghi chú')
                 ->addColumn('checkout_note')->setVarchar(255)->addComment('Ghi chú')
                 ->addColumn('checkin_ip')->setVarchar(45)->addComment('Ip đăng nhập')
                 ->addColumn('checkout_ip')->setVarchar(45)->addComment('Ip đăng nhập')
                 ->addColumn('checkin_lan_ip')->setVarchar(45)->addComment('Ip đăng nhập')
                 ->addColumn('checkout_lan_ip')->setVarchar(45)->addComment('Ip đăng nhập')
                 ->addStatus()->addCreatedAt()->addUpdatedAt()
                 ->addIndex('creator_id')
                 ->addIndex('user_id')
                 ->addForeignKey('creator_id', 'id', 'admin')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addTable('attendance_valid_internal_ids')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('sid')->setVarchar(32)->addComment('Id để valiadate')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('sid')->unique()
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('work_hours')->setPrimaryKey('id')->setSmallInt(5)->unsigned()
                ->addColumn('title')->setVarchar(32)->addComment('Tên ghi nhớ')
                ->addColumn('weekday')->setTinyInt(1)->unsigned()->addComment('Ngày trong tuần')
                ->addColumn('start_time')->setTime()->addComment('Thời gian bắt đầu')
                ->addColumn('end_time')->setTime()->addComment('Thời gian kết thúc')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('public_holidays')->setPrimaryKey('id')->setSmallInt(5)->unsigned()
                ->addColumn('name')->setVarchar(64)->addComment('Tên ngày lễ')
                ->addColumn('date')->setDate()->addComment('Ngày nghỉ')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
        ->addVersion('1.0.2')
            ->addTable('attendance_reports')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('month')->setDate()->addComment('Tháng báo cáo')
                ->addColumn('base_minutes')->setSmallInt(5)->unsigned()->addComment('Số phút cơ sở')
                ->addColumn('work_minutes')->setSmallInt(5)->unsigned()->addComment('Số phút làm việc')
                ->addColumn('allowance_minutes')->setSmallInt(5)->unsigned()->addComment('Số phút nghỉ phép')
                ->addColumn('salary_per_hour')->setDecimal()->unsigned()->addComment('Lương theo giờ')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
         ;

         parent::_init();
     }

     public function initData()
     {
     }
 }
