<?php
/**
 * Class VSProfileInstall
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Profile 1.0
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
        $this->_setTitle("Hồ sơ cá nhân");
        $this->_setDescription("Module quản lý hồ sơ cá nhân");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.4.2"); // Compatible version of CMS
        $this->_setParentClass('Admin');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // Adding settings

        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('profiles')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addPhone()->addEmail()->addAddress()
                ->addColumn('gender')->setTinyInt(1)->addComment('Giới tính')
                ->addColumn('birthday')->setDate()->addComment('Ngày sinh')
                ->addColumn('goverment_id')->setVarchar(16)->addComment('ID, CMND')
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment('Liên kết với account người dùng')
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Người tạo')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('birthday')
                ->addIndex('goverment_id')->unique()
                ->addIndex('admin_id')->unique()
                ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('creator_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function initData() {

    }
}
