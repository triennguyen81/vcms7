<?php
/**
 * Class VSAdminInstall
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2.4
 * @since VCMS 7.0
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
        $this->_setTitle('Admin');
        $this->_setDescription('Module quản lý Admin dành cho quản trị viên VCMS.');
        $this->_setClass($this);
        $this->_setVersion('1.2.4'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Language');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Admin', 'admin/all')->setIcon('user');
        // Adding settings

        // Table schema
        $this->_installerData
            ->addVersion('1.0')
        // Admin schema
            ->addTable('admin')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addEmail('Email admin')
                ->addColumn('password')->setVarchar(255)->addComment('Mật khẩu admin')
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addColumn('last_login')->setDateTime()->notNull()->addComment('Lần đăng nhập cuối')
                ->addColumn('languages_id')->setTinyInt(3)->unsigned()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('email')->unique()
                ->addForeignKey('languages_id', 'id', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // Login schema
            ->addTable('admin_logins')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('admin_id')->setInt(11)->unsigned()->notNull()->addComment('Admin Id')
                ->addColumn('token')->setVarchar(255)->addComment('Login token')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('admin_id')
        // Failed Logins
            ->addTable('admin_failed_logins')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('admin_id')->setInt(11)->unsigned()->notNull()->addComment('Admin Id')
                ->addColumn('ip_address')->setVarchar(255)->notNull()->addComment('Địa chỉ IP')
                ->addColumn('attempted_at')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian đăng nhập fail')
                ->addColumn('lock_until')->setDateTime()->notNull()->addComment()
                ->addCreatedAt()
                ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // Password Resets
            ->addTable('admin_password_resets')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addEmail('Email admin')
                ->addColumn('token')->setVarchar(64)->notNull()->addComment('Token')
                ->addCreatedAt()
                ->addIndex('email')
                ->addForeignKey('email', 'email', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            ->addTable('admin_logins')
                ->modifyColumn('admin_id')->setInt(11)->notNull()->addComment('Admin Id')
                ->addTable('admin')
                ->addColumn('force_change_password')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Yêu cầu đổi mật khẩu')
        ->addVersion('1.2')
            ->addTable('admin')
                ->addPhone()->addAddress()
                ->renameColumn('languages_id', 'language_id')->setTinyInt(3)->unsigned()
        ->addVersion('1.2.1')
            ->addTable('admin')
                ->addColumn('rest_id')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Id REST account')
                ->addIndex('rest_id')
            ->addTable('admin_logs')->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment('Admin Id')
                ->addEmail('Email admin')
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addColumn('ip_address')->setVarchar(64)->addComment('Địa chỉ IP')
                ->addColumn('module')->setVarchar(32)->addComment('Module class')
                ->addColumn('message')->setVarchar(1024)->addComment('Nội dung log')
                ->addCreatedAt()
                ->addIndex('admin_id')
                ->addIndex('ip_address')
                ->addIndex('message')->fullText()
            ->addTable('admin_notifications')->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('type')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Kiểu notification: Pulbic, Nhóm, Cá nhân')
                ->addColumn('object_type')->setVarchar(32)->addComment('Đối tượng')
                ->addColumn('object_id')->setInt(11)->addComment('Id đối tượng')
                ->addColumn('url')->setVarchar(256)->addComment('Đường dẫn đến đối tượng')
                ->addColumn('message')->setVarchar(512)->addComment('Nội dung')
                ->addCreatedAt()->addUpdatedAt()
        ->addVersion('1.2.2')
            ->addTable('admin')
                ->addIndex(['first_name','last_name','email','phone'],'full_search')
                ->addIndex('first_name','ft_first_name')->fullText()
                ->addIndex('last_name','ft_last_name')->fullText()
                ->addIndex('phone')
        ->addVersion('1.2.4')
            ->addTable('admin')
                ->addColumn('skin')->setVarchar(30)->notNull()->defaultValue('green-light')->addComment('Giao diện sử dụng')
                ->modifyColumn('last_login')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->addComment('Lần đăng nhập cuối')
        ;

        parent::_init();
    }

    public function initData()
    {
    }
}
