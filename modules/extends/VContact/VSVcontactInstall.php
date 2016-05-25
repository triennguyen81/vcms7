<<<<<<< HEAD
<?php
/**
 * Class VSVContactInstall
 */

class VSVContactInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thông tin liên hệ");
        $this->_setDescription("Module quản lý danh bạ,thông tin liên hệ chi tiết.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Admin');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thông tin liên hệ')->setIcon('credit-card');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('vcontacts')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('firstname')->setVarchar(32)->addComment('Tên')
                ->addColumn('lastname')->setVarchar(32)->addComment('Họ')
                ->addColumn('gender')->setTinyInt(1)->addComment('Giới tính')
                ->addColumn('birthday')->setDateTime()->addComment('Ngày sinh')
                ->addColumn('personal_id')->setVarchar(12)->notNull()->addComment('ID, CMND')
                ->addColumn('admin_id')->setInt(11)->unsigned()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('first_name','last_name'))->fullText()
                ->addIndex('birthday')
                ->addIndex('personal_id')->unique()
                ->addIndex('admin_id')->unique()
            ->addTable('vcontacts_fields')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('vcontacts_id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(32)->addComment('Tên field')
                ->addColumn('value')->setVarchar(128)->addComment('Dữ liệu field')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('vcontacts_id', 'id', 'vcontacts')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {

    }
}
=======
<?php
/**
 * Class VSVContactInstall
 */

class VSVContactInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thông tin liên hệ");
        $this->_setDescription("Module quản lý danh bạ,thông tin liên hệ chi tiết.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Admin');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thông tin liên hệ')->setIcon('credit-card');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
                ->addTable('vcontacts')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('firstname')->setVarchar(32)->addComment('Tên')
                ->addColumn('lastname')->setVarchar(32)->addComment('Họ')
                ->addColumn('gender')->setTinyInt(1)->addComment('Giới tính')
                ->addColumn('birthday')->setDateTime()->addComment('Ngày sinh')
                ->addColumn('personal_id')->setVarchar(12)->notNull()->addComment('ID, CMND')
                ->addColumn('admin_id')->setInt(11)->unsigned()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('first_name','last_name'))->fullText()
                ->addIndex('birthday')
                ->addIndex('personal_id')->unique()
                ->addIndex('admin_id')->unique()
                ->addTable('vcontacts_fields')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('vcontacts_id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(32)->addComment('Tên field')
                ->addColumn('value')->setVarchar(128)->addComment('Dữ liệu field')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('vcontacts_id', 'id', 'vcontacts')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {

    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
