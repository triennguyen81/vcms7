<?php
/**
 * Class VSProductInstall
 */

class VSBannerInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Banner");
        $this->_setDescription("Module quản lý Banner");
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
        $this->addMenu('Banner', 'banner')->setIcon('shopping-cart')
            ->addMenu('Danh mục', 'category/index/banner')->setIcon('folder-o')
            ->addMenu('Danh sách', 'banner/index')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('banners')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Banner')
            ->addColumn('content')->setText()->addComment('Nội dung Banner')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addColumn('url')->setText()->addComment('Url Banner')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Banner')
            ->addCreatedAt()->addUpdatedAt()
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng Banner (Kích hoạt = 1 | Vô hiệu hóa = 0)')
            ->addIndex('title')->fullText()
        ;
        parent::_init();
    }

    public function createData() {
        
    }
}
