<?php
/**
 * Class VSPermissionInstall
 */

class VSFridgeInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản lý tủ lạnh");
        $this->_setDescription("Chức năng cho quản lý tủ lạnh, nhập hàng và báo cáo số lượng tồn cuối ngày.");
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
        $this->addMenu('Quản lý nước tủ lạnh', 'fridge')->setIcon('indent')
        //      ->addMenu('Bảng kê chi tiết nhập/tồn', 'fridge/info')->setIcon('info')
            ->addMenu('Nước uống còn tồn', 'fridge/Inventory')->setIcon('angle-right')
            ->addMenu('Nhập nước uống', 'fridge/input')->setIcon('angle-right');

        // Table schema
        $this->_installerData->setVersion("1.0")
        // Fridge schema
            ->addTable('fridges')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('type')->setChar(1)->notNull()->defaultValue(1)->addComment('Type product')
            ->addColumn('stores_id')->setInt(11)->addComment('Id stores')
            ->addColumn('admin_id')->setInt(11)->addComment('Use staff fridge')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
        // Fridge Detail
            ->addTable('fridges_details')->setPrimaryKey('id')->setInt(6)->unsigned()
            ->addColumn('fridge_id')->setInt(11)->notNull()->addComment('Id fridge')
            ->addColumn('product_id')->setInt(11)->notNull()->addComment('Id product')
            ->addColumn('quantity')->setSmallInt(6)->addComment('Số lượng')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
        ;
        parent::_init(); 
    }

    public function createData()
    {
    }
}
