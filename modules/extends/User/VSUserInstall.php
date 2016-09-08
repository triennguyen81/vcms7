<?php
/**
 * Class VSUserInstall - Installer for User module.
 * Compatible with: VSInstaller 1.0, VSInstallerData 1.1
 * PHP version 5.6
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 *
 */

class VSUserInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thành Viên");
        $this->_setDescription("Module quản trị thành viên public");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thành viên', 'user')->setIcon('user');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        //table user
            ->addTable('users')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(100)->notNull()->addComment('Tên thành viên')
                ->addColumn('gender')->setTinyInt(2)->defaultValue(1)->addComment('Giới tính: 1-Nam | 2-Nữ | 3-Khác')
                ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
                ->addColumn('password')->setVarchar(255)->addComment('Mật khẩu')
                ->addColumn('birthday')->setDate()->addComment('Ngày sinh')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('name')->fullText()
                ->addIndex('email')->unique()
        //group user
            ->addTable('usergroups')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(32)->notNull()->addComment('Tên nhóm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
        //link user to group
            ->addTable('users_usergroups')
                ->addColumn('users_id')->setInt(11)->notNull()->addComment('id bảng users')->unsigned()
                ->addColumn('usergroups_id')->setInt(11)->notNull()->addComment('id bảng usergroups')->unsigned()
                ->addIndex(array('users_id', 'usergroups_id'))->unique()
                ->addForeignKey('users_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('usergroups_id', 'id', 'usergroups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->setVersion("1.1")
            ->addTable('users')
                ->renameColumn('name','first_name')->setVarchar(20)
                ->addColumn('last_name')->setVarchar(40)->notNull()->addComment('Họ')
                ->addColumn('company')->setVarchar(64)->addComment('Tên công ty')
                ->addColumn('ward')->setVarchar(20)->addComment('Phường')
                ->addColumn('district')->setVarchar(20)->addComment('Quận/Huyện')
                ->addColumn('province')->setVarchar(40)->addComment('Tỉnh/Thành')
            ->addTable('usergroups')
                ->addColumn('description')->setVarchar(255)->addComment("Mô tả nhóm")
        ;

        parent::_init();
    }

    public function createData()
    {

    }
}
