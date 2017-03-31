<?php
/**
 * Class VSStoreInstall
 * @category Module
 * @package Store
 * @author spider (tung.lct@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSStoreInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản lý cửa hàng");
        $this->_setDescription("Module quản lý chi nhánh cửa hàng");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Product');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
         $this->addMenu('Cửa hàng', 'store')->setIcon('university');
        // Adding settings
        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('stores')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment('Tên cửa hàng')
                ->addColumn('avatar')->setVarchar(128)->addComment('Hình ảnh cửa hàng')
                ->addColumn('address')->setVarchar(255)->addComment('Địa chỉ')
                ->addColumn('phone')->setVarchar(20)->addComment('Điện thoại')
                ->addColumn('description')->setText()->addComment('Mô tả cửa hàng')
                ->addColumn('manager_id')->setVarchar(128)->addComment('ID user manager')
                ->addColumn('casher_id')->setVarchar(128)->addComment('ID user casher')
                ->addColumn('staff_id')->setVarchar(128)->addComment('ID user staff')
                ->addStatus()->setChar(1)->defaultValue(1)->notNull()->addComment('Trạng thái')
                ->addCreatedAt()->addUpdatedAt()
                // ->addIndex(array('name','short_name','english_name'))->fulltext()
                ->addIndex('name')->fulltext()
        /**
         * store product table
         */
            ->addTable('store_product')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('store_id')->setInt(11)->notNull()->addComment('Id bảng stores')->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment("Id product")
                ->addColumn('monday')->setInt(5)->addComment('Thứ hai')
                ->addColumn('tuesday')->setInt(5)->addComment('Thứ ba')
                ->addColumn('wednesday')->setInt(5)->addComment('Thứ tư')
                ->addColumn('thursday')->setInt(5)->addComment('Thứ năm')
                ->addColumn('friday')->setInt(5)->addComment('Thứ sáu')
                ->addColumn('saturday')->setInt(5)->addComment('Thứ bảy')
                ->addColumn('sunday')->setInt(5)->addComment('Chủ nhật')
                ->addStatus()->setChar(1)->defaultValue(1)->notNull()->addComment('Trạng thái')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('store_id', 'id', 'stores')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            /**
             * store admin table
             */
            // ->addTable('store_admin')->setPrimaryKey('id')->setInt(11)->unsigned()
            //     ->addColumn('store_id')->setInt(11)->notNull()->addComment('Id bảng stores')->unsigned()
            //     ->addColumn('admin_id')->setInt(11)->unsigned()->addComment("Id admin")
            //     ->addStatus()->setChar(1)->defaultValue(1)->notNull()->addComment('Trạng thái')
            //     ->addCreatedAt()->addUpdatedAt()
            //     ->addForeignKey('store_id', 'id', 'stores')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            //     ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ;

        parent::_init();
    }

    public function createData() {

    }
}
