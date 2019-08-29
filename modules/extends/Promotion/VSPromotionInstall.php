<?php
/**
 * Class VSPromotionInstall
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Tung Le <tung.lct@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.3
 */

class VSPromotionInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Chương trình khuyến mãi');
        $this->_setDescription('Module quản lý sự kiện khuyến mãi, giảm giá sản phẩm...');
        $this->_setClass($this);
        $this->_setVersion('1.3.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Product', 'Order', 'User');
        parent::__construct();
    }

    public function init()
    {
        $this->addMenu('Chương trình khuyến mãi', 'promotion')->setIcon('cart-arrow-down');

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('promotions')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(255)->addComment('Tên chương trình')
            ->addColumn('intro')->setText()->addComment('Mô tả, ghi chú')
            ->addColumn('content')->setText()->addComment('Nội dung chi tiết')
            ->addColumn('start')->setDateTime()->addComment('Thời gian bắt đầu')
            ->addColumn('end')->setDateTime()->addComment('Thời gian kết thúc')
            ->addColumn('min_value')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Giá trị thấp nhất áp dụng')
            ->addColumn('type')->setTinyInt(1)->addComment('Loại chương trình') // Coupon code
            ->addColumn('value_type')->setTinyInt(1)->addComment('Hình thức giảm giá') // Percent or direct value
            ->addColumn('value')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Giá trị khuyến mãi')
            ->addSlug()->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fulltext()
            ->addIndex(['start', 'end'])
        /**
         * Promotion coupon code table.
         */
            ->addTable('promotion_coupon_codes')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('code')->setVarchar(24)->addComment('Mã khuyến mãi')
            ->addColumn('type')->setTinyInt(1)->addComment('Loại mã') // Once or multiple
            ->addColumn('promotion_id')->setInt(11)->unsigned()->addComment('Id chương trình khuyến mãi')
            ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Log table.
         */
            ->addTable('promotion_coupon_code_logs')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('code_id')->setInt(11)->unsigned()->addComment('Id mã khuyến mãi')
            ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
            ->addColumn('order_id')->setInt(11)->unsigned()->addComment('Id đơn hàng')
            ->addColumn('message')->setVarchar(512)->addComment('Nội dung log')
            ->addCreatedAt()
            ->addForeignKey('code_id', 'id', 'promotion_coupon_codes')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addForeignKey('user_id', 'id', 'users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addForeignKey('order_id', 'id', 'orders')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
         * Version 1.1
         */
            ->addVersion('1.1')
            ->addTable('promotions')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->update('promotions', ['lang' => '\'' . VSLanguage::DEFAULT_LANGUAGE . '\''])
        /**
         * Store limit number of public coupon code.
         */
            ->addTable('promotion_coupon_code_limit')
            ->addColumn('code_id')->setInt(11)->unsigned()->addComment('Id mã khuyến mãi')
            ->addColumn('limit')->setMediumInt(8)->unsigned()->addComment('Số lần sử dụng mã tối đa')
            ->addColumn('used_quantity')->setMediumInt(8)->unsigned()->notNull()->defaultValue(0)->addComment('Số lần mã đã sử dụng')
            ->addForeignKey('code_id', 'id', 'promotion_coupon_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Store objects linked to promotion.
         */
            ->addTable('promotions_objects')
            ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()->addComment('Id promotion')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến promotion')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến promotion')
            ->addIndex(['promotion_id', 'object_type', 'object_id'])->unique()
            ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')

        /**
         * Store quantities for promotion with quantity type
         */
            ->addTable('promotions_quantities')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()->addComment('Id promotion')
            ->addColumn('type')->setTinyInt(1)->notNull()->unsigned()->addComment('Hình thức áp dụng')
            ->addColumn('quantity')->setInt(11)->notNull()->unsigned()->addComment('Số lượng sản phẩm áp dụng chương trình')
            ->addIndex(['promotion_id'])->unique()
            ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Version 1.2
         */
            ->addVersion('1.2')
            ->addTable('promotion_logs')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()->addComment('Id promotion')
            ->addColumn('user_id')->setInt(11)->notNull()->unsigned()->addComment('Id user')
            ->addColumn('order_id')->setInt(11)->notNull()->unsigned()->addComment('Id user')
            ->addColumn('order_total')->setDecimal()->unsigned()->addComment('Tổng giá trị đơn hàng')
        /**
         * Version 1.3
         */
            ->addVersion('1.3')
            ->addTable('promotion_coupon_codes')
            ->addCreatedAt()->addUpdatedAt()
        // Don't know why Mr. Nguyen re-added this @.@
        // ->addTable('promotion_coupon_codes_objects')
        //     ->addColumn('code_id')->setInt(11)->notNull()->unsigned()->addComment('Id promotion')
        //     ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến coupon code')
        //     ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến coupon code')
        //     ->addIndex(['code_id', 'object_type', 'object_id'])->unique()
        //     ->addForeignKey('code_id', 'id', 'promotion_coupon_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('promotion_coupon_code_limit')
            ->addIndex(['code_id'])->unique()
            ->addTable('promotions_discount_products')
            ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()->addComment('Id chương trình khuyến mãi')
            ->addColumn('product_id')->setInt(11)->unsigned()->notNull()->addComment('ID của sản phẩm được chọn giảm giá')
            ->addIndex(['promotion_id', 'product_id'])->unique()
            ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('promotions_products_quantities')
            ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()->addComment('Id chương trình khuyến mãi')
            ->addColumn('product_id')->setInt(11)->unsigned()->notNull()->addComment('ID của sản phẩm thuộc nhóm giảm giá')
            ->addColumn('quantity')->setInt(11)->notNull()->unsigned()->addComment('Số lượng sản phẩm áp dụng chương trình')
            ->addIndex(['promotion_id', 'product_id'])->unique()
            ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addVersion('1.3.1')
                ->addTable('promotions')
                    ->addColumn('product_list_type')->setTinyInt()->defaultValue(0)->addComment('Loại danh sách sản phẩm')
                    ->addColumn('onepay_promotion_id')->setVarchar(64)->addComment('Mã khuyến mãi Onepay')
        ;
        parent::_init();

    }
    public function initData()
    {

    }
}
