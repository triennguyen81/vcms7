<?php
/**
 * Class VSWarehouseInstall
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Warehouse 1.0
 */

class VSWarehouseInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Kho hàng');
        $this->_setDescription('Module quản lý sản phẩm xuất, nhập, tồn trong kho hàng');
        $this->_setClass($this);
        $this->_setVersion('1.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies(array('Admin','Product'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Kho hàng', 'warehouse')->setIcon('archive')
            ;
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('warehouses')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addLocation()->addStatus()->addCreatedAt()->addUpdatedAt()->addIsDeleted()
                ->addIndex('title')->fullText()
                ->addIndex('phone')->fullText()
                ->addIndex('email')->fullText()
            ->addTable('warehouse_delivery_points')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addLocation()->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('phone')->fullText()
                ->addIndex('email')->fullText()
            ->addTable('warehouses_delivery_points')
                ->addColumn('warehouse_id')->setInt(11)->unsigned()->addComment('Id kho hàng')
                ->addAbstractRelationship()
                ->addForeignKey('warehouse_id', 'id', 'warehouses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('warehouse_trackings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addColumn('warehouse_id')->setInt(11)->unsigned()->addComment('Id kho hàng')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('product_title')->setVarchar(128)->notNull()->addComment('Tên sản phẩm')
                ->addColumn('product_sku')->setVarchar(50)->addComment('Mã sản phẩm')
                ->addColumn('unit_id')->setSmallInt(5)->unsigned()->addComment('Id đơn vị tính')
                ->addColumn('inventory')->setInt(11)->unsigned()->addComment('Tồn kho hiện tại')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('warehouse_id', 'product_id', 'unit_id'))->unique()
                ->addIndex('warehouse_id')
                ->addIndex('product_id')
                ->addForeignKey('warehouse_id', 'id', 'warehouses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('warehouse_tracking_times')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('warehouse_id')->setInt(11)->unsigned()->addComment('Id kho hàng')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người nhập hàng')
                ->addColumn('deliver_id')->setInt(11)->unsigned()->addComment('Id người giao hàng')
                ->addColumn('date')->setDate()->addComment('Ngày ghi nhận')
                ->addColumn('note')->setText()->addComment('Ghi chú')
                ->addColumn('locked')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Dữ liệu bị khoá')
                ->addCreatedAt()->addUpdatedat()
                ->addIndex('warehouse_id')
                ->addIndex('user_id')
                ->addIndex('deliver_id')
                ->addForeignKey('warehouse_id', 'id', 'warehouses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('warehouse_tracking_items')->setPrimaryKey('id')->setBigInt(20)->unsigned()
                ->addColumn('tracking_id')->setInt(11)->unsigned()->addComment('Id liên kết sản phẩm kho hàng')
                ->addColumn('tracking_time_id')->setInt(11)->unsigned()->addComment('Id lần nhập hàng')
                ->addColumn('deposit')->setInt(11)->unsigned()->addComment('Số hàng nhập')
                ->addColumn('withdraw')->setInt(11)->unsigned()->addComment('Số hàng xuất')
                ->addColumn('quantity')->setInt(11)->unsigned()->addComment('Số hàng tồn kiểm kê')
                ->addColumn('inventory')->setInt(11)->unsigned()->addComment('Số hàng tồn theo hệ thống')
                ->addColumn('note')->setText()->addComment('Ghi chú')
                // These fill is for later updating series of record
                ->addColumn('date')->setDate()->addComment('Ngày ghi nhận')
                ->addCreatedAt()->addUpdatedat()
                ->addIndex('tracking_id')
                ->addForeignKey('tracking_time_id', 'id', 'warehouse_tracking_times')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('tracking_id', 'id', 'warehouse_trackings')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            ->addTable('warehouses')
                ->addColumn('benchmark_days')->setTinyInt(3)->unsigned()->notNull()->defaultValue(5)->addComment('Ngày tính để đặt hàng')
                ->addColumn('order_days')->setTinyInt(3)->unsigned()->notNull()->defaultValue(7)->addComment('Số ngày đặt hàng thêm')
                ->addColumn('needed_order')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Trạng thái cần đặt hàng')
            ->addTable('warehouse_target_weekdays')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addColumn('tracking_id')->setInt(11)->unsigned()->addComment('Id kho hàng')
                ->addColumn('monday')->setSmallInt(5)->unsigned()->addComment('Thứ hai')
                ->addColumn('tuesday')->setSmallInt(5)->unsigned()->addComment('Thứ ba')
                ->addColumn('wednesday')->setSmallInt(5)->unsigned()->addComment('Thứ tư')
                ->addColumn('thursday')->setSmallInt(5)->unsigned()->addComment('Thứ năm')
                ->addColumn('friday')->setSmallInt(5)->unsigned()->addComment('Thứ sáu')
                ->addColumn('saturday')->setSmallInt(5)->unsigned()->addComment('Thứ bảy')
                ->addColumn('sunday')->setSmallInt(5)->unsigned()->addComment('Chủ nhật')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('tracking_id')->unique()
                ->addForeignKey('tracking_id','id','warehouse_trackings')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function initData()
    {

    }
}
