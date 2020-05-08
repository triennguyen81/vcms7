<?php
/**
 * Class VSOrderInstall
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.6.2
 * @since VCMS 7.0, Order 1.0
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
        $this->_setTitle('Đơn hàng');
        $this->_setDescription('Module quản lý Đơn đặt hàng');
        $this->_setClass($this);
        $this->_setVersion('1.6.4.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Product','File');

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đơn hàng', 'order')->setIcon('credit-card');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('orders')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id người đặt hàng')
                ->addColumn('name')->setVarchar(255)->addComment('Tên người đặt hàng')
                ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại người đặt hàng')
                ->addColumn('email')->setVarchar(64)->addComment('Email người đặt hàng')
                ->addColumn('address')->setVarchar(255)->addComment('Địa chỉ người đặt hàng')
                ->addColumn('billing_name')->setVarchar(255)->notNull()->addComment('Tên người đặt hàng')
                ->addColumn('billing_phone')->setVarchar(50)->notNull()->addComment('Số điện thoại người đặt hàng')
                ->addColumn('billing_email')->setVarchar(50)->notNull()->addComment('Email người đặt hàng')
                ->addColumn('billing_address')->setVarchar(255)->notNull()->addComment('Địa chỉ người nhận, địa chỉ giao hàng')
                ->addColumn('receiver_name')->setVarchar(255)->notNull()->addComment('Tên người đặt hàng')
                ->addColumn('receiver_phone')->setVarchar(50)->notNull()->addComment('Số điện thoại người đặt hàng')
                ->addColumn('receiver_email')->setVarchar(50)->notNull()->addComment('Email người đặt hàng')
                ->addColumn('receiver_address')->setVarchar(255)->notNull()->addComment('Địa chỉ người nhận, địa chỉ giao hàng')
                ->addColumn('payment_type')->setTinyInt(1)->unsigned()->addComment('Hình thức thanh toán')
                ->addColumn('status')->setTinyInt(2)->unsigned()->defaultValue(0)->addComment('Tình trạng đơn hàng')
                ->addColumn('shipping_fee')->setDecimal()->addComment('Phí shipping')
                ->addColumn('total')->setDecimal()->unsigned()->addComment('Tổng giá trị đơn hàng, chưa bao gồm ship')
                ->addCreatedAt()->addUpdatedAt()
            ->addTable('orders_products')
                ->addColumn('order_id')->setInt()->unsigned()
                ->addColumn('product_id')->setInt()->unsigned()->addComment('Id sản phẩm')
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề sản phẩm')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả tóm tắt sản phẩm')
                ->addColumn('image')->setVarchar(255)->addComment('Hình ảnh minh họa sản phẩm')
                ->addColumn('price')->setDecimal()->unsigned()->addComment('Đơn giá sản phẩm')
                ->addColumn('sell_price')->setDecimal()->unsigned()->addComment('Giá sau khi giảm')
                ->addColumn('quantity')->setMediumInt(8)->unsigned()->addComment('Số lượng sản phẩm')
                ->addIndex(['order_id', 'product_id'])->unique()
                ->addForeignKey('order_id', 'id', 'orders')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            ->addTable('orders')
                ->addColumn('code')->setVarchar(32)->addComment('Mã đơn hàng')
                ->addColumn('need_invoice')->setTinyInt(1)->unsigned()->addComment('Yêu cầu xuất hoá đơn')
                ->addColumn('company_name')->setVarchar(255)->addComment('Tên công ty')
                ->addColumn('company_address')->setVarchar(255)->addComment('Địa chỉ công ty')
                ->addColumn('company_tax_code')->setVarchar(12)->addComment('Mã số thuế')
                ->addColumn('note')->setVarchar(512)->addComment('Ghi chú thêm từ Khách hàng')
                ->addColumn('token')->setVarchar(60)->addComment('Token liên kết với system cookie')
        ->addVersion('1.2')
            ->addTable('orders')
                ->addColumn('transaction_id')->setVarchar(16)->addComment('Mã giao dịch từ Payment gateway')
        ->addVersion('1.3')
            ->addTable('orders')
                ->addColumn('province')->setInt()->unsigned()->addComment('Id Tỉnh thành')
                ->addColumn('district')->setInt()->unsigned()->addComment('Id Quận/Huyện')
                ->addColumn('ward')->setInt()->unsigned()->addComment('Id Phường/Xã')
                ->addColumn('receiver_province')->setInt()->unsigned()->addComment('Id Tỉnh thành')
                ->addColumn('receiver_district')->setInt()->unsigned()->addComment('Id Quận/Huyện')
                ->addColumn('receiver_ward')->setInt()->unsigned()->addComment('Id Phường/Xã')
                ->addColumn('billing_province')->setInt()->unsigned()->addComment('Id Tỉnh thành')
                ->addColumn('billing_district')->setInt()->unsigned()->addComment('Id Quận/Huyện')
                ->addColumn('billing_ward')->setInt()->unsigned()->addComment('Id Phường/Xã')
        ->addVersion('1.4')
            ->addTable('orders_products')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('type')->setTinyInt(1)->unsigned()->defaultValue(1)->addComment('Loại sản phẩm: Simple, Virtual, Configuration, Bundle, Group, Downloadable')
                ->addColumn('sku')->setVarchar(50)->addComment('Mã sản phẩm')
            ->addTable('order_product_items')
                ->addColumn('parent_id')->setInt()->unsigned()->addComment('Id sản phẩm cha')
                ->addColumn('product_id')->setInt()->unsigned()->addComment('Id sản phẩm')
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề sản phẩm')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả tóm tắt sản phẩm')
                ->addColumn('sku')->setVarchar(50)->addComment('Mã sản phẩm')
                ->addColumn('image')->setVarchar(255)->addComment('Hình ảnh minh họa sản phẩm')
                ->addColumn('price')->setDecimal()->unsigned()->addComment('Đơn giá sản phẩm')
                ->addColumn('sell_price')->setDecimal()->unsigned()->addComment('Giá sau khi giảm')
                ->addColumn('quantity')->setMediumInt(8)->unsigned()->addComment('Số lượng sản phẩm')
                ->addIndex(['parent_id', 'product_id'])->unique()
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.5')
            ->addTable('orders')
                ->addColumn('tracking_code')->setVarchar(20)->addComment('Mã vận đơn')
        ->addVersion('1.6')
            ->addTable('orders_products')
                ->addColumn('total')->setDecimal()->unsigned()->addComment('Thành tiền')
            ->addTable('order_product_items')
                ->addColumn('total')->setDecimal()->unsigned()->addComment('Thành tiền')
        ->addVersion('1.6.1')
            ->addTable('orders')
                ->addIndex([
                    'code', 'name', 'billing_name', 'receiver_name',
                    'email', 'billing_email', 'receiver_email',
                    'phone', 'billing_phone', 'receiver_phone',
                    'address', 'billing_address', 'receiver_address'
                ], 'ft_search')->fullText()
        ->addVersion('1.6.2')
            ->addTable('orders_products')
                ->addColumn('cost')->setDecimal()->unsigned()->addComment('Giá gốc')
                ->addColumn('discount_note')->setText()->addComment('Ghi chú')
        ->addVersion('1.6.3')
            ->addTable('order_address')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('order_id')->setInt()->unsigned()->notNull()->addComment('Id thành viên')
                ->addColumn('full_name')->setVarchar(100)->addComment('Tên thành viên')
                ->addColumn('country')->setVarchar(128)->addComment('Quốc gia')
                ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
                ->addColumn('address')->setVarchar(128)->addComment('địa chỉ đường, số nhà')
                ->addColumn('address_2')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('province')->setVarchar(100)->addComment('Tên Tỉnh thành')
                ->addColumn('city')->setVarchar(100)->addComment('Tên Tp/Quận/Huyện')
                ->addColumn('zip_code')->setVarchar(11)->addComment('Mã bưu điện')
                ->addColumn('instruction')->setVarchar(250)->addComment('chỉ dẫn tìm địa chỉ')
                ->addColumn('security_code')->setVarchar(11)->addComment('mã bảo mật tòa nhà')
                ->addColumn('receive_sat')->setTinyInt(1)->defaultValue(0)->addComment('Nhận hàng vào thứ 7')
                ->addColumn('receive_sun')->setTinyInt(1)->defaultValue(0)->addComment('Nhận hàng vào chủ nhật')
                ->addForeignKey('order_id', 'id', 'orders')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('order_id')
        ->addVersion('1.6.4')
            ->addTable('orders_products')
                ->modifyColumn('description')->setVarchar(512)->addComment('Mô tả tóm tắt sản phẩm')
            ->addTable('order_product_items')
                ->modifyColumn('description')->setVarchar(512)->addComment('Mô tả tóm tắt sản phẩm')
        ->addVersion('1.6.4.1')
            ->addTable('order_product_items')
                ->addForeignKey('parent_id', 'id', 'orders_products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.6.4.2')
            ->addTable('order_address')
                ->addColumn('type')->setTinyInt(1)->defaultValue(1)->addComment('type shipping/billing')
        ;
        parent::_init();
    }

    public function initData()
    {}
}
