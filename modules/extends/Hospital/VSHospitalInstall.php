<?php
/**
 * Class VSHospitalInstall
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1.1
 * @since VCMS 7.5
 */
class VSHospitalInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Bệnh viện');
        $this->_setDescription('Module quản lý các vấn đề và nội dung liên quan đến bệnh viện.');
        $this->_setClass($this);
        $this->_setVersion('1.1.3'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies(['Category', 'Article', 'User', 'Profile','Label']);
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bệnh viện','hospital')->setIcon('hospital-o')
            ->addMenu('Lịch đặt khám', 'hospital/booking')->setIcon('calendar')
            ->addMenu('Khoa', 'category/index/hospital')->setIcon('th-large')
            ->addMenu('Dịch vụ', 'hospital/service')->setIcon('ambulance')
            ->addMenu('Bác sĩ', 'hospital/doctor')->setIcon('user-md')
            ->addMenu('Kết quả xét nghiệm', 'hospital/examreport')->setIcon('vcard');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('doctors')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('profile_id')->setInt(11)->unsigned()->addComment('Id profile')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug bác sĩ')
                ->addColumn('certificate')->setText()->addComment('Chứng nhận')
                ->addColumn('experience')->setText()->addComment('Kinh nghiệm')
                ->addColumn('expertise')->setText()->addComment('Chuyên môn')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('profile_id')->unique()
                ->addForeignKey('profile_id', 'id', 'profiles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('doctors')
                ->addColumn('degree')->setVarchar(32)->addComment('Học vị')
                ->addColumn('position')->setVarchar(32)->addComment('Chức vụ')
        ->addVersion('1.1')
            ->addTable('hospital_booking_auths')->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('code')->setChar(6)->addComment('Mã xác thực')
                ->addEmail()->addPhone()
                ->addColumn('type')->setTinyInt(1)->unsigned()->addComment('Phương thức xác thực')
                ->addCreatedAt()
                ->addIndex('code')->unique()
            ->addTable('hospital_bookings')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id người book')
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ')
                ->addColumn('gender')->setTinyInt(2)->defaultValue(1)->addComment('Giới tính: 1-Nam | 2-Nữ | 3-Khác')
                ->addColumn('birthday')->setDate()->addComment('Ngày sinh')
                ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
                ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
                ->addColumn('time')->setDateTime()->addComment('Thời gian book')
                ->addColumn('doctor_id')->setInt()->unsigned()->addComment('Id bác sĩ')
                ->addColumn('doctor_name')->setVarchar(64)->addComment('Tên bác sĩ')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('doctor_id', 'id', 'doctors')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.1.1')
            ->addTable('hospital_patients')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id user bệnh nhân')
                ->addColumn('code')->setVarchar(32)->addComment('Mã bệnh nhân')
                ->addIndex('user_id')->unique()
                ->addIndex('code')
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('hospital_exam_reports')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('patient_id')->setInt()->unsigned()->addComment('Id bệnh nhân')
                ->addColumn('title')->setVarchar(256)->addComment('Tên xét nghiệm')
                ->addColumn('date')->setDate()->addComment('Ngày lấy mẫu')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('patient_id')->addIndex('date')
                ->addForeignKey('patient_id', 'id', 'hospital_patients')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.1.2')
            ->addTable('hospital_bookings')
                ->addColumn('address')->setVarchar(255)->addComment('Địa chỉ')
                ->addColumn('department_id')->setInt(11)->unsigned()->addComment('Id khoa được book')
                ->addColumn('department_title')->setVarchar(255)->addComment('Tên khoa được book')
                ->addColumn('symptom')->setVarchar(1024)->addComment('Triệu chứng bệnh')
        ->addVersion('1.1.3')
            ->addTable('doctors')
                ->addColumn('order')->setMediumInt()->unsigned()->addComment('Sắp xếp')
        ;

        parent::_init();
    }

    public function initData() {
        $modelVirtual = VSModel::load('Virtual');
        $modelVirtual->add([
            'name'         => 'Dịch vụ',
            'intro'        => 'Quản lý dịch vụ của các khoa',
            'class'        => 'HospitalService',
            'parent_class' => 'Article',
            'status'       => 1,
        ], false);

        $modelVirtual->add([
            'name'         => 'Profile bác sĩ',
            'intro'        => 'Quản lý dịch vụ của các khoa',
            'class'        => 'DoctorProfile',
            'parent_class' => 'Profile',
            'status'       => 1,
        ], false);

        $modelVirtual->add([
            'name'         => 'Khoa đặt lịch khám',
            'intro'        => 'Quản lý các khoa dành cho chức năng đặt lịch',
            'class'        => 'HospitalBookingDepartment',
            'parent_class' => 'Label',
            'status'       => 1,
        ], false);
    }
}
