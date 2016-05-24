<?php
/**
 * Class VSProductInstall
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
        $this->_setTitle("Quản trị Thành Viên");
        $this->_setDescription("Module thành viên");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thành viên', 'product')->setIcon('user')
            ->addMenu('Danh sách', 'user/index')->setIcon('list')
            ->addMenu('Nhóm thành viên', 'user/group')->setIcon('users');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        //table user
            ->addTable('users')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên thành viên')
            ->addColumn('gender')->setInt(1)->notNull()->addComment('Giới tính')
            ->addColumn('email')->setVarchar(128)->notNull()->addComment('Email')
            ->addColumn('password')->setVarchar(255)->notNull()->addComment('Mật khẩu')
            ->addColumn('birthday')->setDateTime()->addComment('Ngày sinh')
            ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
            ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('name')->fullText()
        //group user
            ->addTable('usergroups')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(32)->notNull()->addComment('Tên nhóm')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự nhóm')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fullText()
        //link user to group
            ->addTable('users_usergroups')
            ->addColumn('users_id')->setInt(11)->notNull()->addComment('id bảng users')->unsigned()
            ->addColumn('usergroups_id')->setInt(11)->notNull()->addComment('id bảng usergroups')->unsigned()            
            ->addIndex(array('users_id', 'usergroups_id'))->unique()
            ->addForeignKey('users_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('usergroups_id', 'id', 'usergroups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData()
    {

    }
}
