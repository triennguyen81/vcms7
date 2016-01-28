<?php
/**
 * Class VSAdminInstall
 */

class VSAdminInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Admin");
        $this->_setDescription("Module quản lý Admin dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("1.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản trị Admin')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('admin')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('email')->setVarchar(128)->addComment('Email admin')
            ->addColumn('password')->setVarchar(255)->addComment('Mật khẩu admin')
            ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
            ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
            ->addColumn('last_login')->setDateTime()->notNull()->addComment('Lần đăng nhập cuối')
            ->addColumn('wrong_times')->setTinyInt(0)->notNull()->defaultValue(0)->addComment('Số lần đăng nhập sai')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng admin (Bật | Tắt)')
            ->addColumn('created_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
            ->addColumn('updated_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
            ->addIndex('email')->unique()
            ->addTable('admin_failed_logins')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('admin_id')->setInt(11)->unsigned()->notNull()->addComment('Admin Id')
            ->addColumn('ip_address')->setVarchar(255)->notNull()->addComment('Địa chỉ IP')
            ->addColumn('attempted_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
            ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
    }
}
