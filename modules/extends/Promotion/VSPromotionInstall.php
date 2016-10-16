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
                ->addColumn('title')->setVarchar(255)->addComment('Tên sự kiện')
                ->addColumn('intro')->setText()->addComment('Mô tả, ghi chú')
                ->addColumn('start_day')->setDateTime()->addComment('Thời gian bắt đầu')
                ->addColumn('end_day')->setDateTime()->addComment('Thời gian kết thúc')
                ->addColumn('type')->setTinyInt(1)->addComment('Loại khuyến mãi') // Earn point or discount
                ->addColumn('sequence')->setTinyInt(1)->addComment('Áp dụng trình tự với hình thức khác') // Can be used together with other codes
                ->addColumn('value_type')->setTinyInt(1)->addComment("Hình thức giảm giá") // Percent or direct value
                ->addColumn('value')->setInt(11)->addComment('Giá trị khuyến mãi')
                ->addColumn('min_apply_value')->setInt(11)->addComment('Giá trị tối thiểu để nhận khuyến mãi')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            //table obj-promotion
            ->addTable('promotions_objects')
            ->addColumn('promotion_id')->setInt(11)->notNull()->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến promotion')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến promotion')
            ->addIndex(array('promotion_id', 'object_type', 'object_id'))->unique()
            ->addForeignKey('promotion_id', 'id', 'promotions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            //table code
            ->addTable('codes')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('code')->setVarchar(128)->addComment('Mã khuyến mãi')
            /**
             * Codes & objects relationship.
             */
            ->addTable('codes_objects')
            ->addColumn('code_id')->setInt(11)->notNull()->unsigned()->addComment('id code')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến code')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến code')
            ->addIndex(array('code_id', 'object_type', 'object_id'))->unique()
            ->addForeignKey('code_id', 'id', 'codes')->fkDelete('CASCADE')->fkUpdate('CASCADE');

        parent::_init();

    }
    public function createData()
    {

    }
}
