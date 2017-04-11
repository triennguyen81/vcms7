<?php
/**
 * Class VSPermissionInstall
 */

class VSPurchaseInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản lý nguyên liệu");
        $this->_setDescription("Chức năng cho quản lý cửa hàng đặt nguyên liệu, nhập nguyên liệu, khai báo số lượng nguyên liệu xử dụng và yêu cầu thêm hàng.");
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
        $this->addMenu('Quản lý nguyên liệu', 'purchase')->setIcon('shopping-cart')
            ->addMenu('Đặt nguyên liệu', 'purchase/order')->setIcon('angle-right')
            ->addMenu('Nhập nguyên liệu', 'purchase/input')->setIcon('angle-right')
            ->addMenu('Nguyên liệu thực tế dùng', 'purchase/Inventory')->setIcon('angle-right')
            ->addMenu('Đề xuất thêm nguyên liệu', 'purchase/propose')->setIcon('angle-right')
            ->addMenu('Nhập nước uống', 'purchase/inputwater')->setIcon('angle-right')
            ->addMenu('Nước uống còn tồn', 'purchase/inventorywater')->setIcon('angle-right')
        ;
        // Table schema
        $this->_installerData->setVersion("1.0")
        // Purchase schema
            ->addTable('purchases')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('type')->setChar(1)->notNull()->defaultValue(1)->addComment('Type product')
            ->addColumn('stores_id')->setInt(11)->addComment('Id store')
            ->addColumn('admin_id')->setInt(11)->addComment('Use manager store')
            ->addStatus()->addCreatedAt()->addUpdatedAt()

        // Purchase Detail
            ->addTable('purchases_details')->setPrimaryKey('id')->setInt(6)->unsigned()
            ->addColumn('purchase_id')->setInt(11)->notNull()->addComment('Id purchase')
            ->addColumn('product_id')->setInt(11)->notNull()->addComment('Id product')
            ->addColumn('quantity')->setSmallInt(6)->addComment('Số lượng đặt')
            ->addColumn('price')->setInt(11)->unsigned()->addComment('Giá Sp')
            ->addStatus()->addCreatedAt()->addUpdatedAt()

        // Purchase Propose
            ->addTable('purchases_proposes')->setPrimaryKey('id')->setInt(6)->unsigned()
            ->addColumn('stores_id')->setInt(11)->notNull()->addComment('Id use')
            ->addColumn('product_id')->setInt(11)->notNull()->addComment('Id product')
            ->addColumn('quantity')->setFloat(6)->addComment('Số lượng yêu cầu ')
            ->addColumn('price')->setInt(11)->unsigned()->addComment('Giá Sp')
            ->addColumn('notice')->setVarchar(255)->addComment('Ghi chú')
            ->addColumn('date_at')->setDateTime()->notNull()->addComment('Ngày khai báo')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
        ;

        parent::_init();
        
    }

    public function createData()
    {
    }
}
