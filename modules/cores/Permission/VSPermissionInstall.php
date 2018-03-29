<?php
/**
 * Class VSPermissionInstall
 * @category Module
 * @package Permission
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1.1
 * @since VCMS 7.0, Permission 1.0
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
        $this->_setTitle('Phân quyền');
        $this->_setDescription('Chức năng phân quyền quản trị viên theo nhóm, vai trò, quyền đặc biệt cho từng quản trị viên.');
        $this->_setClass($this);
        $this->_setVersion('1.1.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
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
        $this->_installerData->addVersion('1.0')
            // Group schema
            ->addTable('groups')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
                ->addTitle('Tên nhóm')->notNull()->addDescription()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            // Permission schema
            ->addTable('permissions')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addTitle('Tên quyền')->notNull()->addDescription()
                ->addColumn('path')->setVarchar(1024)->addComment('Đường dẫn phân quyền')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(['title', 'path'])->fullText()
            // Group & Permission relationship
            ->addTable('groups_permissions')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('groups_id')->setTinyInt(3)->unsigned()->addComment('Id group')
                ->addColumn('permissions_id')->setSmallInt(6)->unsigned()->addComment('Id permission')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(['groups_id', 'permissions_id'])
                ->addForeignKey('groups_id', 'id', 'groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('permissions_id', 'id', 'permissions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            // Admin & Group relationship
            ->addTable('admin_groups')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment('Id admin')
                ->addColumn('groups_id')->setTinyInt(3)->unsigned()->addComment('Id group')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(['admin_id', 'groups_id'])->unique()
                ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('groups_id', 'id', 'groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            // Role schema
            ->addTable('roles')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addTitle('Tên nhóm')->notNull()->addDescription()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            // Admin & Role relationship
                ->addTable('admin_roles')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment('Id admin')
                ->addColumn('roles_id')->setSmallInt(3)->unsigned()->addComment('Id role')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(['admin_id', 'roles_id'])
                ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('roles_id', 'id', 'roles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            // Group & Permission relationship
            ->addTable('groups_roles')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('groups_id')->setTinyInt(3)->unsigned()->addComment('Id group')
                ->addColumn('roles_id')->setSmallInt(6)->unsigned()->addComment('Id role')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(['groups_id', 'roles_id'])
                ->addForeignKey('groups_id', 'id', 'groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('roles_id', 'id', 'roles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            ->addTable('groups')
                ->addColumn('view_in_admin_form')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Hiển thị ở giao diện tạo admin')
                ->addColumn('view_in_other')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Hiển thị ở giao diện khác')
                ->addIndex(['view_in_admin_form', 'view_in_other'])
                ->addIndex('view_in_other')
                ->addTable('roles')
                ->addColumn('view_in_admin_form')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Hiển thị ở giao diện tạo admin')
                ->addColumn('view_in_other')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Hiển thị ở giao diện khác')
                ->addIndex(['view_in_admin_form', 'view_in_other'])
                ->addIndex('view_in_other')
            ->addTable('groups_permissions')
                ->renameColumn('groups_id', 'group_id')->setTinyInt(3)->unsigned()->addComment('Id group')
                ->renameColumn('permissions_id', 'permission_id')->setSmallInt(6)->unsigned()->addComment('Id permission')
            ->addTable('admin_groups')
                ->renameColumn('groups_id', 'group_id')->setTinyInt(3)->unsigned()->addComment('Id group')
            ->addTable('admin_roles')
                ->renameColumn('roles_id', 'role_id')->setSmallInt(3)->unsigned()->addComment('Id role')
            ->addTable('groups_roles')
                ->renameColumn('groups_id', 'group_id')->setTinyInt(3)->unsigned()->addComment('Id group')
                ->renameColumn('roles_id', 'role_id')->setSmallInt(6)->unsigned()->addComment('Id role')
        ->addVersion('1.1.1')
            ->addTable('groups')
                ->addColumn('default_route')->setVarchar(64)->addComment('Đường dẫn mặc định')
        ;

        parent::_init();
        // Just sample functions
        // ->addVersion('1.1')
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        //->addForeignKey('languages_id','id','languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // ->addVersion('1.2')
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->addVersion('2.1')
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->addVersion('3.2')
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
    }

    public function initData()
    {
        $permissionModel  = VSModel::load('Permission');
        $permissions = [
            [
                'title'       => 'Chọn chế độ quản trị',
                'description' => 'Cho phép chọn chế độ quản trị ở Top Right Menu',
                'path'        => 'admin/changemode',
            ],
            [
                'title'       => 'Thêm quyền',
                'description' => 'Thêm phân quyền mới cho quản trị viên',
                'path'        => 'permission/add',
            ],
            [
                'title' => 'Thêm ngôn ngữ mới',
                'path'  => 'language/add',
            ],
            [
                'title' => 'Vô hiệu hóa ngôn ngữ',
                'path'  => 'language/setstatus',
            ],
            [
                'title' => 'Quản lý module',
                'path'  => 'module',
            ],
            [
                'title' => 'Quản trị phân quyền',
                'path'  => 'permission',
            ],
            [
                'title' => 'Quản lý module ảo',
                'path'  => 'virtual',
            ],
            [
                'title' => 'Quản lý menu admin',
                'path'  => 'adminmenu',
            ],
            [
                'title' => 'Quản lý nội dung hướng dẫn sử dụng',
                'path'  => 'helper',
            ],
            [
                'title' => 'Quản lý tag',
                'path'  => 'tag',
            ],
            [
                'title' => 'Cấu hình các thông số lập trình',
                'path'  => 'setting/dev',
            ],
            [
                'title' => 'Xem danh sách loại file',
                'path'  => 'file/type',
            ],
            [
                'title' => 'Quyền root',
                'path'  => 'full',
            ]
        ];

        foreach ($permissions as $data) {
            if (!$permissionModel->add($data)) {
                throw new VSException('Có lỗi xảy ra trong quá trình tạo các phân quyền mặc định');
            }
        }

        $groupModel = VSModel::load($permissionModel,'Group');
        if (!($groupDevId = $groupModel->add(['title'=>'Developers'])) {
            throw new VSException('Có lỗi xảy ra trong quá trình tạo tài khoản Developer');
        }

        $fullPermission = $permissionModel->getByPath('full');

        $groupModel->addPermission($groupDevId,$fullPermission->getId());

        return true;
    }
}
