<?php
/**
 * Class VSOrderInstall
 */

class VSOrderInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Đơn hàng");
        $this->_setDescription("Module quản lý Đơn hàng dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setDependencies('', 'Article', 'Label');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đơn hàng', 'order')->setIcon('product-hunt');
            // ->addMenu('Danh mục', 'category/index/product')->setIcon('angle-right')
            // ->addMenu('Danh sách', 'product/index')->setIcon('angle-right')
            // ->addMenu('Thuộc tính đơn giản', 'productproperties')->setIcon('angle-right');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('orders')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên người nhận')
            ->addColumn('phone')->setVarchar(128)->notNull()->addComment('Số điện thoại người nhận')
            ->addColumn('email')->setVarchar(50)->addComment('Email người nhận')
            ->addColumn('address')->setVarchar(255)->addComment('Địa chỉ người nhận') 
            ->addColumn('payments')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Hình thức thanh toán') 
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('orders_items')
            ->addColumn('orders_id')->setInt(11)->unsigned()
            ->addColumn('object_type')->setVarchar(50)->addComment('Loại đối tượng')
            ->addColumn('price')->setVarchar(12)->addComment('Giá')
            ->addColumn('quantum')->setVarchar(50)->addComment('Số lượng')
            ->addColumn('item_id')->setVarchar(32)->notNull()->addComment('Thuộc tính của đơn hàng')
            ->addIndex(array('orders_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('orders_id', 'id', 'orders')->fkDelete('CASCADE')->fkUpdate('CASCADE');
        parent::_init();
    }

    public function createData()
    {}
}
