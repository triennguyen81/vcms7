<?php
/**
 * Class VSCompanyInstall
 */

class VSProjectInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Dự án");
        $this->_setDescription("Module quản lý các dự án.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Dự án','project')->setIcon('th-list')
            ->addMenu('Lĩnh vực','category/index/project')->setIcon('list')
            ->addMenu('Danh sách dự án','project/index')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        // Chia ngành nghề
            ->addTable('projects')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên dự án')
                ->addColumn('code')->setVarchar(12)->addComment('Mã dự án')
                ->addColumn('start_date')->setDate()->addComment('Ngày bắt đầu')
                ->addColumn('end_date')->setDate()->addComment('Ngày kết thúc')
                ->addColumn('parent_id')->setMediumInt(8)->notNull()->defaultValue(0)->addComment('Id dự án cha')
                ->addColumn('status')->setVarchar(20)->addComment('Tình trạng')
                ->addColumn('circumstance')->setVarchar(20)->addComment('Trạng thái')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','code'))->fullText()
                ->addIndex('parent_id')
        ;

        parent::_init();
    }
}
