<?php
/**
 * Class VSHospitalInstall
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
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
        $this->_setVersion('1.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies(['Category', 'Article', 'Profile']);
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bệnh viện','hospital')->setIcon('hospital-o')
            ->addMenu('Khoa', 'category/index/hospital')->setIcon('th-large')
            ->addMenu('Dịch vụ', 'hospital/service')->setIcon('ambulance')
            ->addMenu('Bác sĩ', 'hospital/doctor')->setIcon('user-md');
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
    }
}
