<?php
/**
 * Class VSSupportonlineInstall
 */

class VSEmailInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Email thông báo");
        $this->_setDescription("Module quản lý thông tin đăng ký nhận tin của khách hàng");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Email thông báo', 'email')->setIcon('envelope-o')
        // ->addMenu('Danh sách', 'email/index')->setIcon('envelope-o')
        // ->addMenu('Danh mục', 'category/module/supportonline')->setIcon('list')
        ;

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('emails')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(255)->addComment('Tên khách hàng')
            ->addColumn('email')->setVarchar(255)->notNull()->addComment('Email khách hàng')
            ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại của khách hàng')
            ->addStatus()->addCreatedAt()->addUpdatedAt();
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

    public function createData()
    {

    }
}
