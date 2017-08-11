<?php
/**
 * Class VSStoreInstall
 * @category Module
 * @package Store
 * @author spider (tung.lct@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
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
        $this->_setTitle("Cửa hàng");
        $this->_setDescription("Module quản lý chi nhánh cửa hàng");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies(array('Product','Admin','Permission'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
         $this->addMenu('Cửa hàng', 'store')->setIcon('university');
        // Adding settings
        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('stores')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment('Tên cửa hàng')
                ->addColumn('address')->setVarchar(255)->addComment('Địa chỉ')
                ->addColumn('phone')->setVarchar(20)->addComment('Điện thoại')
                ->addColumn('description')->setText()->addComment('Mô tả cửa hàng')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('name')->fulltext()
                ->addIndex('address')->fulltext()
                ->addIndex('phone')->fulltext()
            ->addTable('store_roles')
                ->addColumn('store_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('group_id')->setTinyInt(3)->unsigned()->addComment('Id nhóm')
                ->addIndex(array('store_id','user_id', 'group_id'))->unique()
                ->addForeignKey('store_id','id','stores')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('user_id','id','admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('group_id','id','groups')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('store_targets')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('store_id')->setInt(11)->unsigned()->addComment('Id cửa hàng')
                ->addColumn('time')->setSmallInt(5)->unsigned()->notNull()->defaultValue(1)->addComment('Lần thiết lập')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('store_id','time'))->unique()
                ->addForeignKey('store_id','id','stores')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('store_target_weekdays')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('target_id')->setInt(11)->unsigned()->addComment('Id chỉ tiêu')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('product_title')->setVarchar(128)->notNull()->addComment('Tên Sản phẩm')
                ->addColumn('product_sku')->setVarchar(50)->addComment('Mã sản phẩm') // Change to 'SKU' from version 1.1
                ->addColumn('monday')->setSmallInt(5)->unsigned()->addComment('Thứ hai')
                ->addColumn('tuesday')->setSmallInt(5)->unsigned()->addComment('Thứ ba')
                ->addColumn('wednesday')->setSmallInt(5)->unsigned()->addComment('Thứ tư')
                ->addColumn('thursday')->setSmallInt(5)->unsigned()->addComment('Thứ năm')
                ->addColumn('friday')->setSmallInt(5)->unsigned()->addComment('Thứ sáu')
                ->addColumn('saturday')->setSmallInt(5)->unsigned()->addComment('Thứ bảy')
                ->addColumn('sunday')->setSmallInt(5)->unsigned()->addComment('Chủ nhật')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('target_id')
                ->addIndex('product_id')
                ->addForeignKey('target_id','id','store_targets')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id','id','products')->fkDelete('SET NULL')->fkUpdate('CASCADE')

            ;

        parent::_init();
    }

    public function initData() {

    }
}
