<?php
/**
 * Class VSCompanyInstall
 */

class VSContentInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setDependencies('Project','Admin');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Content','content')->setIcon('file-word-o');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        // Chia ngành nghề
            ->addTable('content_requests')->setPrimaryKey('id')->setSmallInt(11)->unsigned()
                ->addColumn('user_id')->setSmallInt(6)->unsigned()->addComment('Id người yêu cầu')
                ->addColumn('projects_id')->setSmallInt(6)->unsigned()->addComment('Id dự án')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề bài viết')
                ->addColumn('grade')->setVarchar(1)->addComment('Loại bài A, B, C')
                ->addColumn('quantity')->setTinyInt(4)->unsigned()->notNull()->addComment('Số lượng')
                ->addColumn('type')->setVarchar(32)->addComment('Thể loại: tin tức, giới thiệu')
                ->addColumn('structure')->setVarchar(20)->addComment('Bố cục nội dung')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('title','type'))->fullText()
                ->addIndex(array('grade','user_id','content_id','project_id'))
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addTable('content_assigns')->setPrimaryKey('id')->setSmallInt(11)->unsigned()
                ->addColumn('user_id')->setSmallInt(6)->unsigned()->addComment('Id người nhận')
                ->addColumn('content_requests_id')->setSmallInt(6)->unsigned()->addComment('Id yêu cầu')
                ->addCreatedAt()
                ->addIndex(array('user_id','content_requests_id'))
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
                ->addForeignKey('content_requests_id', 'id', 'content_requests')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }
}
