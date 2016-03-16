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
        $this->_setDependencies('Category');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Sản phẩm', 'product')->setIcon('shopping-cart')
            ->addMenu('Danh mục', 'category/module/product')->setIcon('folder-o')
            ->addMenu('Danh sách', 'product/index')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('products')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('categories_id')->setInt(11)->unsigned()->notNull()->addComment('Id của Sản phẩm')
            ->addColumn('images_id')->setInt(11)->unsigned()->notNull()->addComment('Id của Hình ảnh')
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Sản phẩm')
            ->addColumn('slug')->setVarchar(128)->notNull()->addComment('Slug Sản phẩm')
            ->addColumn('intro')->setVarchar(1024)->addComment('Intro Sản phẩm')
            ->addColumn('content')->setText()->addComment('Nội dung Sản phẩm')
            ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề Sản phẩm')
            ->addColumn('price')->setInt(11)->unsigned()->addComment('Giá bán Sản phẩm')
            ->addColumn('discount_price')->setInt(11)->unsigned()->addComment('Giá giảm Sản phẩm')
            ->addColumn('stock')->setInt(11)->unsigned()->addComment('Tồn kho Sản phẩm')
            ->addColumn('keyword')->setVarchar(128)->addComment('Từ khóa Sản phẩm')
            ->addColumn('description')->setVarchar(128)->addComment('Mô tả Sản phẩm')
            ->addColumn('image')->setText()->addComment('Hình ảnh Sản phẩm')
            ->addColumn('image_title')->setVarchar(128)->addComment('Tiêu đề Hình ảnh Sản phẩm')
            ->addColumn('image_description')->setVarchar(255)->addComment('Mô tả Hình ảnh Sản phẩm')
            ->addColumn('image_alt')->setVarchar(128)->addComment('Alt Hình ảnh Sản phẩm')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Sản phẩm')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('categories_id', 'images_id'))
            ->addIndex('title')->fullText()
            ->addIndex('slug')->unique()
            ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }
}
