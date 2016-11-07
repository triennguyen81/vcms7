<?php
/**
 * Class VSPromotionInstall
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Tung Le <tung.lct@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $this->_setTitle("Chương trình khuyến mãi");
        $this->_setDescription("Module quản lý sự kiện khuyến mãi, giảm giá sản phẩm...");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Product');
        parent::__construct();
    }

    public function init()
    {
        $this->addMenu('Chương trình khuyến mãi', 'promotion')->setIcon('cart-arrow-down');

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('promotions')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->addComment('Tên chương trình')
                ->addColumn('intro')->setText()->addComment('Mô tả, ghi chú')
                ->addColumn('content')->setText()->addComment('Nội dung chi tiết')
                ->addColumn('start')->setDateTime()->addComment('Thời gian bắt đầu')
                ->addColumn('end')->setDateTime()->addComment('Thời gian kết thúc')
                ->addColumn('min_value')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Giá trị thấp nhất áp dụng')
                ->addColumn('type')->setTinyInt(1)->addComment('Loại chương trình') // Coupon code
                ->addColumn('value_type')->setTinyInt(1)->addComment("Hình thức giảm giá") // Percent or direct value
                ->addColumn('value')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Giá trị khuyến mãi')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            //table obj-promotion
            // ->addTable('promotions_objects')
            // ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()
            // ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến promotion')
            // ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến promotion')
            // ->addIndex(array('promotion_id', 'object_type', 'object_id'))->unique()
            // ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            //table code
            ->addTable('promotion_coupon_codes')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('code')->setVarchar(24)->addComment('Mã khuyến mãi')
                ->addColumn('type')->setTinyInt(1)->addComment('Loại mã') // Once or multiple
                ->addColumn('promotion_id')->setInt(11)->unsigned()->addComment("Id chương trình khuyến mãi")
                ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            /**
             * Codes & objects relationship.
             */
            ->addTable('promotion_coupon_codes_objects')
                ->addColumn('code_id')->setInt(11)->notNull()->unsigned()->addComment('id code')
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến code')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến code')
                ->addIndex(array('code_id', 'object_type', 'object_id'))->unique()
                ->addForeignKey('code_id', 'id', 'promotion_coupon_codes')->fkDelete('CASCADE')->fkUpdate('CASCADE');

        parent::_init();

    }
    public function createData()
    {

    }
}
