<?php
/**
 * Class VSStoreInstall
 * @category Module
 * @package Store
 * @author spider (tung.lct@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSReporteverydayInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Báo cáo bán hàng");
        $this->_setDescription("Module quản lý báo cáo kết quả bán hàng");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Store');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
         $this->addMenu('Báo cáo', 'reporteveryday')->setIcon('flag')
            // ->addMenu('Biểu đồ doanh số', 'reporteveryday/barchart')->setIcon('angle-right')
            // ->addMenu('Thống kê doanh số', 'reporteveryday/statistical')->setIcon('angle-right')
            ->addMenu('Đổi tiền', 'reporteveryday/changemoney')->setIcon('angle-right')
            ->addMenu('Kết quả bán hàng', 'reporteveryday/salesresults')->setIcon('angle-right')
        ;  
        // Adding settings
        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('changemoney')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(255)->addComment('Tiêu đề')
                ->addColumn('store_id')->setVarchar(255)->addComment('Mã cửa hàng')
                ->addColumn('firstday')->setDecimal()->unsigned()->addComment('Tiền nhận')
                ->addColumn('papers')->setDecimal()->unsigned()->addComment('Tiền giấy')
                ->addColumn('coins')->setDecimal()->unsigned()->addComment('Tiền xu')
                ->addCreatedAt()->addUpdatedAt()

            //table reporteverydays   
            ->addTable('reporteverydays')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('stores_id')->setInt(11)->addComment('Id store')
                ->addColumn('quantity')->setSmallInt(6)->addComment('Số lượng bán')
                ->addColumn('quantity_require')->setSmallInt(6)->addComment('Số lượng yêu cầu')
                ->addColumn('money')->setInt(11)->addComment('Doanh số bán hàng')
                ->addColumn('report_at')->setDateTime()->notNull()->addComment('Ngày khai báo')
                ->addCreatedAt()->addUpdatedAt()
            //table detail reporteverydays
            ->addTable('reporteveryday_details')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('reporteveryday_id')->setInt(11)->addComment('Id reporteveryday')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment("Id product")
                ->addColumn('quantity')->setSmallInt(6)->addComment('Số lượng bán')
                ->addColumn('quantity_require')->setSmallInt(6)->addComment('Số lượng yêu cầu')
                ->addColumn('price')->setInt(11)->addComment('Giá bán')
                ->addColumn('money')->setInt(11)->addComment('Doanh số bán hàng')
                ->addColumn('report_at')->setDateTime()->notNull()->addComment('Ngày khai báo')
                ->addCreatedAt()->addUpdatedAt()
        ;

        parent::_init();
    }

    public function createData() {

    }
}
