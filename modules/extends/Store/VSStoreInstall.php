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
                ->addColumn('monday')->setInt(5)->addComment('Thứ hai')
                ->addColumn('tuesday')->setInt(5)->addComment('Thứ ba')
                ->addColumn('wednesday')->setInt(5)->addComment('Thứ tư')
                ->addColumn('thursday')->setInt(5)->addComment('Thứ năm')
                ->addColumn('friday')->setInt(5)->addComment('Thứ sáu')
                ->addColumn('saturday')->setInt(5)->addComment('Thứ bảy')
                ->addColumn('sunday')->setInt(5)->addComment('Chủ nhật')
                ->addColumn('manager_id')->setInt(11)->addComment('ID user manager')
                ->addColumn('casher_id')->setInt(11)->addComment('ID user casher')
                ->addColumn('staff_id')->setInt(11)->addComment('ID user staff')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                // ->addIndex(array('name','short_name','english_name'))->fulltext()
                ->addIndex('name')->fulltext()
            // ->addTable('business_fields')->setPrimaryKey('id')->setInt(11)->unsigned()
            //     ->addColumn('business_id')->setInt(11)->unsigned()
            //     ->addColumn('key')->setVarchar(32)->addComment('Tên field')
            //     ->addColumn('value')->setVarchar(128)->addComment('Dữ liệu field')
            //     ->addStatus()->addCreatedAt()->addUpdatedAt()
            //     ->addForeignKey('business_id', 'id', 'businesses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {

    }
}
