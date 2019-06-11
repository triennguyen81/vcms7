<?php
/**
 * Class VSEmployeeInstall
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */

class VSEmployeeInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Quản lý nhân viên');
        $this->_setDescription('Module quản lý thông tin nhân viên của doanh nghiệp - Thuộc phân hệ HRM');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies('Admin');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Nhân viên', 'employee')->setIcon('id-card');
        // Adding settings
        // Table schema

        $this->_installerData->addVersion('1.0')
            ->addTable('departments')->setPrimaryKey('id')->setSmallInt()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên phòng ban')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả phòng ban')
                ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id phòng ban/nhóm cha')
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Số trái')
                ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Số phải')
                ->addColumn('key')->setVarchar(32)->addComment('Khóa')
                ->addStatus()
                ->addIndex(['parent_id', 'left', 'right'])
                ->addIndex(['name','description'],'ft_search')->fullText()
            ->addTable('employees')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addColumn('gender')->setTinyInt(1)->unsigned()->addComment('Giới tính')
                ->addColumn('birthday')->setDate()->addComment('Ngày tháng năm sinh')
                ->addColumn('title')->setVarchar(64)->addComment('Chức vụ')
                ->addColumn('company_email')->setVarchar(64)->addComment('Email công ty')
                ->addEmail('Email cá nhân')->addPhone()->addAddress()->addStatus()
                ->addColumn('start_date')->setDate()->addComment('Ngày bắt đầu làm việc')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('name')->fullText()
            ->addTable('departments_employees')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('department_id')->setSmallInt()->unsigned()->addComment('Id phòng ban')
                ->addColumn('employee_id')->setInt()->unsigned()->addComment('Id nhân viên')
                ->addIndex('department_id')
                ->addIndex('employee_id')
                ->addIndex('department_id','employee_id')->unique()
        ;

        parent::_init();
    }

    public function initData()
    {
    }
}
