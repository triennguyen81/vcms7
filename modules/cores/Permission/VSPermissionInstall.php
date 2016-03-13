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
        $this->_setTitle("Quản trị phân quyền");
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
        $this->addMenu('Quản trị phân quyền','permission')->setIcon('key')
            ->addMenu('Danh sách quyền', 'permission/index')->setIcon('list')
            ->addMenu('Quản lý nhóm', 'permission/group')->setIcon('group')
            ->addMenu('Quản trị nhóm quyền', 'permission/role')->setIcon('user-md')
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
            ->addColumn('title')->setVarchar(32)->notNull()->addComment('Tên quyền')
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

    //  public function createData() {
    //      $languageModel = VSModel::getInstance()->load('VSLanguageModel');
    //      $data = array(
    //          'languages_code'   => 'vi',
    //          'languages_name'   => 'Vietnamese',
    //          'languages_native' => 'Tiếng Việt',
    //          'languages_status' => 1
    //      );
    //
    //      if(!$languageModel->add($data))
    //         throw new Exception("Có lỗi xảy ra trong quá trình tạo data cho ngôn ngữ");
    //
    //     return true;
    //  }
}
