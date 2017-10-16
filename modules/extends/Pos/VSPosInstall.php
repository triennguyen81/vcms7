<?php
/**
 * Class VSPosInstall
 * @category Module
 * @package Pos
 * @author spider (tung.lct@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Cửa hàng");
        $this->_setDescription("Module quản lý chi nhánh cửa hàng, các điểm bán hàng");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        $this->_setDependencies(array('Product','Admin','Permission','Order'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
         $this->addMenu('Cửa hàng', 'pos')->setIcon('university')
            ->addMenu('Báo cáo tổng quan', 'pos')->setIcon('area-chart')
            ->addMenu('Danh sách cửa hàng', 'pos/all')->setIcon('list')
            ;
        // Adding settings
        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('poss')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addLocation()->addStatus()->addCreatedAt()->addUpdatedAt()->addIsDeleted()
                ->addIndex(array('title','description','address'))->fulltext()
                ->addIndex('address')->fulltext()
                ->addIndex('phone')->fulltext()
                ->addIndex('email')->fulltext()
                ->addForeignKey('creator_id','id','admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('pos_roles')
                ->addColumn('pos_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('group_id')->setTinyInt(3)->unsigned()->addComment('Id nhóm')
                ->addIndex(array('pos_id','user_id', 'group_id'))->unique()
                ->addForeignKey('pos_id','id','poss')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('user_id','id','admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('group_id','id','groups')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('pos_targets')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addColumn('pos_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('product_title')->setVarchar(128)->notNull()->addComment('Tên Sản phẩm')
                ->addColumn('product_sku')->setVarchar(50)->addComment('Mã sản phẩm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('pos_id')
                ->addIndex('product_id')
                ->addForeignKey('pos_id','id','poss')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id','id','products')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('creator_id','id','admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            /**
             * Table store history of product price change. This for calculating sales target later.
             */
            ->addTable('pos_target_prices')->setPrimaryKey('id')->setBigInt(20)->unsigned()
                ->addColumn('target_id')->setInt(11)->unsigned()->addComment('Id chỉ tiêu')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('price')->setDecimal()->unsigned()->addComment('Giá tại thời điểm thay đổi')
                ->addCreatedAt()
                ->addIndex(array('target_id','created_at'))
                ->addForeignKey('target_id','id','pos_targets')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id','id','products')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('pos_target_weekdays')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('target_id')->setInt(11)->unsigned()->addComment('Id chỉ tiêu')
                ->addColumn('monday')->setSmallInt(5)->unsigned()->addComment('Thứ hai')
                ->addColumn('tuesday')->setSmallInt(5)->unsigned()->addComment('Thứ ba')
                ->addColumn('wednesday')->setSmallInt(5)->unsigned()->addComment('Thứ tư')
                ->addColumn('thursday')->setSmallInt(5)->unsigned()->addComment('Thứ năm')
                ->addColumn('friday')->setSmallInt(5)->unsigned()->addComment('Thứ sáu')
                ->addColumn('saturday')->setSmallInt(5)->unsigned()->addComment('Thứ bảy')
                ->addColumn('sunday')->setSmallInt(5)->unsigned()->addComment('Chủ nhật')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('target_id')
                ->addForeignKey('target_id','id','pos_targets')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('pos_target_days')->setPrimaryKey('id')->setBigInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addColumn('target_id')->setInt(11)->unsigned()->addComment('Id chỉ tiêu')
                ->addColumn('date')->setDate()->notNull()->addComment('Ngày lưu chỉ tiêu')
                ->addColumn('quantity')->setInt(11)->unsigned()->addComment('Số lượng chỉ tiêu')
                ->addForeignKey('target_id','id','pos_targets')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            /**
             * Table store 1-1 relationship between warehouse and pos.
             * This mean the internal warehouse of a store.
             */
            ->addTable('pos_warehouses')
                ->addColumn('pos_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('warehouse_id')->setInt(11)->unsigned()->addComment('Id kho hàng')
                ->addColumn('is_internal')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Kho hàng nội bộ')
                ->addIndex('pos_id')
                ->addIndex('warehouse_id')
                ->addForeignKey('pos_id','id','poss')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('pos_transaction_category')
                ->addColumn('pos_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('category_id')->setSmallInt(5)->unsigned()->addComment('Hạng mục giao dịch')
                ->addIndex(array('pos_id','category_id'))->unique()
            ->addTable('pos_sales')
                ->addColumn('pos_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người bán hàng')
                ->addColumn('order_id')->setInt(11)->unsigned()->addComment('Id đơn hàng')
                ->addColumn('date')->setDate()->addComment('Ngày ghi nhận')
                ->addColumn('locked')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Khoá record')
                ->addIndex(array('pos_id','user_id','order_id'))
                ->addIndex('user_id')
                ->addIndex('order_id')
                ->addForeignKey('pos_id','id','poss')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('user_id','id','admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('order_id','id','orders')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ;

        parent::_init();
    }

    public function initData() {

    }
}
