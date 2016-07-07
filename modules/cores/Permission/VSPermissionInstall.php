<?php
/**
 * Class VSPermissionInstall
 */

class VSPermissionInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Phân quyền");
        $this->_setDescription("Chức năng phân quyền quản trị viên theo nhóm, vai trò, quyền đặc biệt cho từng quản trị viên.");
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
        $this->addMenu('Phân quyền', 'permission')->setIcon('key')
            ->addMenu('Danh sách quyền', 'permission/index')->setIcon('list')
            ->addMenu('Nhóm người dùng', 'permission/group')->setIcon('group')
            ->addMenu('Nhóm quyền', 'permission/role')->setIcon('user-md')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        // Group schema
            ->addTable('groups')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
            ->addColumn('title')->setVarchar(64)->notNull()->addComment('Tên nhóm')
            ->addColumn('description')->setVarchar(128)->addComment('Mô tả nhóm')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
        // Permission schema
            ->addTable('permissions')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
            ->addColumn('title')->setVarchar(64)->notNull()->addComment('Tên quyền')
            ->addColumn('description')->setVarchar(128)->addComment('Mô tả quyền')
            ->addColumn('path')->setVarchar(1024)->addComment('Đường dẫn phân quyền')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('title', 'path'))->fullText()
        // Group & Permission relationship
            ->addTable('groups_permissions')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
            ->addColumn('groups_id')->setTinyInt(3)->unsigned()->addComment('Id group')
            ->addColumn('permissions_id')->setSmallInt(6)->unsigned()->addComment('Id permission')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('groups_id', 'permissions_id'))
            ->addForeignKey('groups_id', 'id', 'groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('permissions_id', 'id', 'permissions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // Admin & Group relationship
            ->addTable('admin_groups')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
            ->addColumn('admin_id')->setInt(11)->unsigned()->addComment('Id admin')
            ->addColumn('groups_id')->setTinyInt(3)->unsigned()->addComment('Id group')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('admin_id', 'groups_id'))->unique()
            ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('groups_id', 'id', 'groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // Role schema
            ->addTable('roles')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
            ->addColumn('title')->setVarchar(64)->notNull()->addComment('Tên nhóm')
            ->addColumn('description')->setVarchar(128)->addComment('Mô tả nhóm')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
        // Admin & Role relationship
            ->addTable('admin_roles')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
            ->addColumn('admin_id')->setInt(11)->unsigned()->addComment('Id admin')
            ->addColumn('roles_id')->setSmallInt(3)->unsigned()->addComment('Id role')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('admin_id', 'roles_id'))
            ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('roles_id', 'id', 'roles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // Group & Permission relationship
            ->addTable('groups_roles')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
            ->addColumn('groups_id')->setTinyInt(3)->unsigned()->addComment('Id group')
            ->addColumn('roles_id')->setSmallInt(6)->unsigned()->addComment('Id permission')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('groups_id', 'roles_id'))
            ->addForeignKey('groups_id', 'id', 'groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('roles_id', 'id', 'roles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
        // Just sample functions
        // ->setVersion("1.1")
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        //->addForeignKey('languages_id','id','languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // ->setVersion("1.2")
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->setVersion("2.1")
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->setVersion("3.2")
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
    }

    public function createData()
    {
        $permission  = VSPermission::getInstance();
        $permissions = array(
            array(
                'permissions_title' => 'Thêm ngôn ngữ mới',
                'permissions_path'  => 'language/add',
            ),
            array(
                'permissions_title' => 'Vô hiệu hóa ngôn ngữ',
                'permissions_path'  => 'language/setstatus',
            ),
            array(
                'permissions_title' => 'Quản lý module',
                'permissions_path'  => 'module',
            ),
            array(
                'permissions_title' => 'Quản trị phân quyền',
                'permissions_path'  => 'permission',
            ),
            array(
                'permissions_title' => 'Quản lý module ảo',
                'permissions_path'  => 'virtual',
            ),
            array(
                'permissions_title' => 'Quản lý menu admin',
                'permissions_path'  => 'adminmenu',
            ),
            array(
                'permissions_title' => 'Quản lý nội dung hướng dẫn sử dụng',
                'permissions_path'  => 'helper',
            ),
            array(
                'permissions_title' => 'Quản lý bài viết',
                'permissions_path'  => 'article',
            ),
            array(
                'permissions_title' => 'Quản lý tag',
                'permissions_path'  => 'tag',
            ),
            array(
                'permissions_title' => 'Cấu hình các thông số lập trình',
                'permissions_path'  => 'setting/dev',
            ),
            array(
                'permissions_title' => 'Xem danh sách loại file',
                'permissions_path'  => 'file/types',
            ),
        );

        foreach ($permissions as $data) {
            if (!$permission->add($data)) {
                throw new VSException("Có lỗi xảy ra trong quá trình tạo các phân quyền mặc định");
            }
        }

        return true;
    }
}
