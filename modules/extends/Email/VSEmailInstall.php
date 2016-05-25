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
        $this->_setDescription("Module quản lý cbaosemail nhận thông báo từ quản trị");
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
            ->addColumn('title')->setVarchar(100)->notNull()->addComment('Tên khách hàng')
            ->addColumn('email')->setVarchar(100)->addComment('Email khách hàng')

            ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự hiển thị')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng (Kích hoạt = 1 | Vô hiệu hóa = 0)')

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

    public function createData()
    {

    }
}
