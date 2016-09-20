<?php
/**
 * Class VSProfileInstall
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSProfileInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thông tin người dùng");
        $this->_setDescription("Module dành cho người dùng tự quản lý thông tin cá nhân");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setParentClass('Admin');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('profiles')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addColumn('gender')->setTinyInt(1)->addComment('Giới tính')
                ->addColumn('birthday')->setDateTime()->addComment('Ngày sinh')
                ->addColumn('personal_id')->setVarchar(12)->notNull()->addComment('ID, CMND')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Liên kết với account người dùng')
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Người tạo')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('birthday')
                ->addIndex('personal_id')->unique()
                ->addIndex('user_id')->unique()
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('profile_fields')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('profiles_id')->setInt(11)->unsigned()
                ->addColumn('key')->setVarchar(32)->addComment('Tên field')
                ->addColumn('value')->setVarchar(128)->addComment('Dữ liệu field')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('profiles_id', 'id', 'profiles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {

    }
}
