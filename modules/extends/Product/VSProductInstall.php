<?php
/**
 * Class VSProductInstall
 */

class VSProductInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Sản phẩm");
        $this->_setDescription("Module quản lý Sản phẩm dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Category', 'Article', 'Label');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Sản phẩm', 'product')->setIcon('product-hunt')
            ->addMenu('Danh mục', 'category/index/product')->setIcon('angle-right')
            ->addMenu('Danh sách', 'product/index')->setIcon('angle-right')
            ->addMenu('Thuộc tính đơn giản', 'productproperties')->setIcon('angle-right');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('products')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Sản phẩm')
            ->addColumn('slug')->setVarchar(128)->notNull()->addComment('Slug Sản phẩm')
            ->addColumn('code')->setVarchar(50)->addComment('Mã sản phẩm')
            ->addColumn('intro')->setText()->addComment('Giới thiệu sản phẩm')
            ->addColumn('content')->setText()->addComment('Nội dung sản phẩm')
            ->addColumn('in_stock')->setInt(11)->addComment('Số sản phẩm tồn kho')
            ->addColumn('price')->setInt(11)->unsigned()->addComment('Giá bán')
            ->addColumn('discount_price')->setInt(11)->unsigned()->addComment('Giá khuyến mãi')
            ->addColumn('title_tag')->setVarchar(150)->addComment('Tag tiêu đề Sản phẩm')
            ->addColumn('meta_keyword')->setVarchar(150)->addComment('Từ khóa Sản phẩm')
            ->addColumn('meta_description')->setVarchar(255)->addComment('Mô tả Sản phẩm')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự Sản phẩm')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('title', 'code', 'intro'))->fullText()
            ->addIndex('slug')->unique()
            ->addTable('products_objects')
            ->addColumn('products_id')->setInt(11)->notNull()->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến sản phẩm')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến sản phẩm')
            ->addIndex(array('products_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('products_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData()
    {
        $virtualModel = VSModel::getInstance()->load('Virtual');
        $virtualModel->add(array(
            'virtuals_name'         => "Thuộc tính đơn giản",
            'virtuals_into'         => "Chức năng tạo các thuộc tính đơn giản cho sản phẩm",
            'virtuals_class'        => "productproperties",
            'virtuals_parent_class' => "Label",
            'virtuals_status'       => 1,
        ), false);
    }
}
