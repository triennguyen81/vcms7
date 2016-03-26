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
        // Project table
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
        // Website table
            ->addTable('websites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên website')
                ->addColumn('homepage')->setVarchar(1024)->addComment('URL Homepage')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','homepage'))->fullText()
        // Website >< Project
            ->addTable('projects_websites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('projects_id')->setSmallInt(6)->unsigned()->notNull()->addComment('Id dự án')
                ->addColumn('websites_id')->setInt(11)->unsigned()->notNull()->addComment('Id website')
                ->addIndex(array('projects_id','websites_id'))->unique()
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('websites_id', 'id', 'websites')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // Keywords table
            ->addTable('keywords')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('websites_id')->setInt(11)->unsigned()->notNull()->addComment('Id website')
                ->addColumn('keyword')->setVarchar(64)->notNull()->addComment('Từ khoá')
                ->addColumn('landingpage')->setVarchar(1024)->addComment('Đường dẫn URL cho landing page')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('keyword','landingpage'))->fullText()
                ->addIndex('websites_id')
                ->addForeignKey('websites_id', 'id', 'websites')->fkDelete('CASCADE')->fkUpdate('CASCADE')

        ;

    }
}
