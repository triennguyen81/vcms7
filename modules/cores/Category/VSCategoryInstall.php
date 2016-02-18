<?php
/**
 * Class VSCategoryInstall
 */

class VSCategoryInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Danh mục");
        $this->_setDescription("Module quản lý Danh mục dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("1.0"); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản trị Danh mục')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('categories')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Danh mục')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('parent_id', 'left', 'right', 'modules_class', 'slug'))
            ->addIndex('slug')->unique()
            ->addIndex('title')->fullText();
    }
}
