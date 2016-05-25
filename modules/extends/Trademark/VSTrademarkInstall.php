<?php
/**
 * Class VSArticleInstall
 */

class VSTrademarkInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thương hiệu");
        $this->_setDescription("Chức năng quản lý Thương Hiệu.");
        $this->_setClass($this);
        $this->_setVersion("1.3"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies(array('Category', 'Admin'));
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thương Hiệu', 'trademark')->setIcon('newspaper-o')
            ->addMenu('Danh mục', 'category/index/trademark')->setIcon('folder-o')
            ->addMenu('Danh sách', 'trademark/index')->setIcon('list');

        // Adding settings

        // Table schema
        $this->_installerData
            ->setVersion("1.3")->addTable('trademarks')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->addComment('Tên Thương Hiệu')
            ->addColumn('slug')->setVarchar(128)->addComment('Slug Thương Hiệu')
            ->addColumn('description')->setVarchar(1024)->addComment('Mô tả Thương Hiệu')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Thương Hiệu')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fullText()
            ->addIndex('slug')->unique();
        parent::_init();
    }

    public function createData()
    {

    }
}
