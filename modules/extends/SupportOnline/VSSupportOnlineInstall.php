<?php
/**
 * Class VSSupportOnlineInstall
 */

class VSSupportOnlineInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị hỗ trợ trực tuyến");
        $this->_setDescription("Module quản lý các tài khoản hỗ trợ trực tuyến");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Hỗ trợ trực tuyến', 'supportonline')->setIcon('support')
            ->addMenu('Danh sách', 'supportonline/index')->setIcon('support')
            ->addMenu('Danh mục', 'category/module/supportonline')->setIcon('list')
        ;

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('support_online')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(100)->notNull()->addComment('Tên tài khoản')
            ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại')
            ->addColumn('mobile')->setVarchar(20)->addComment('Số điện thoại di động')
            ->addColumn('email')->setVarchar(128)
            ->addColumn('skype')->setVarchar(50)
            ->addColumn('yahoo')->setVarchar(50)
            ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự hiển thị tài khoản')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng tài khoản (Kích hoạt = 1 | Vô hiệu hóa = 0)')
            ->addColumn('categories_id')->setInt(11)->unsigned()->addComment('Id của Danh mục')->notNull()
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex('categories_id')
            ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // ->addForeignKey($column, $refColumn, $refTable)->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
        // Just sample functions
        // ->setVersion("1.1")
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        // ->setVersion("1.2")
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->setVersion("2.1")
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->setVersion("3.2")
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
    }
}
