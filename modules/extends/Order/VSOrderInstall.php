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
        $this->_setDescription("Module quản lý Đơn đặt hàng");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setDependencies('', 'Article', 'Label');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đơn hàng', 'order')->setIcon('credit-card');
        // ->addMenu('Danh mục', 'category/index/product')->setIcon('angle-right')
        // ->addMenu('Danh sách', 'product/index')->setIcon('angle-right')
        // ->addMenu('Thuộc tính đơn giản', 'productproperties')->setIcon('angle-right');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('orders')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(255)->addComment('Tên người đặt hàng')
            ->addColumn('phone')->setVarchar(50)->addComment('Số điện thoại người đặt hàng')
            ->addColumn('email')->setVarchar(50)->addComment('Email người đặt hàng')
            ->addColumn('receiver_name')->setVarchar(255)->notNull()->addComment('Tên người đặt hàng')
            ->addColumn('receiver_phone')->setVarchar(50)->notNull()->addComment('Số điện thoại người đặt hàng')
            ->addColumn('receiver_email')->setVarchar(50)->notNull()->addComment('Email người đặt hàng')
            ->addColumn('receiver_address')->setVarchar(255)->notNull()->addComment('Địa chỉ người nhận, địa chỉ giao hàng')
            ->addColumn('payments')->setVarchar(255)->addComment('Hình thức thanh toán')
            ->addColumn('status')->setTinyInt(2)->defaultValue(1)->addComment('Tình trạng đơn hàng: 1-Mới đặt chưa xử lý | 2-Đã xử lý | 3-Giao dịch thành công | 4-Hủy')
            ->addCreatedAt()->addUpdatedAt()

            ->addTable('orders_objects')
            ->addColumn('orders_id')->setInt(11)->unsigned()
            ->addColumn('object_type')->setVarchar(50)->addComment('Loại đối tượng')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết với đơn hàng')
            ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề của đối tượng đặt hàng')
            ->addColumn('description')->setVarchar(255)->addComment('Mô tả tóm tắt đối tượng đặt hàng')
            ->addColumn('image')->setText()->addComment('Hình ảnh minh họa đối tượng đặt hàng')
            ->addColumn('price')->setInt(11)->unsigned()->addComment('Đơn giá cho đối tượng đặt hàng')
            ->addColumn('currency')->setVarchar(12)->addComment('Tiền tệ, vd: USD, VND, ...')
            ->addColumn('amount')->setTinyInt(1)->unsigned()->addComment('Số lượng đối tượng đặt hàng')
            ->addIndex(array('orders_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('orders_id', 'id', 'orders')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->setVersion("1.1")
            ->addTable('orders_objects_data')
            ->addColumn('orders_id')->setInt(11)->unsigned()
            ->addColumn('object_type')->setVarchar(50)->addComment('Loại đối tượng')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết với đơn hàng')
            ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề của đối tượng đặt hàng')
            ->addIndex(array('orders_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('orders_id', 'id', 'orders')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->setVersion('1.2')
            ->addTable('orders')
            ->addColumn('total_price')->setInt(11)->unsigned()->notNull()
        ;
        parent::_init();
    }

    public function createData()
    {}
}
