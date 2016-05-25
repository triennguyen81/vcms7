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
        $this->_setTitle("SEO: Content");
        $this->_setDescription("Quản lý bài viết dành cho Digital Marketing.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Project','Admin','File');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Content','content')->setIcon('file-word-o');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        /**
         * Content requests table, store request data from SEOs or any other people.
         * User request must choose project for it (Should one content be for many project?)
         */
            ->addTable('content_requests')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()
                    ->defaultValue(0)->addComment('Id người yêu cầu')
                ->addColumn('projects_id')->setSmallInt(6)->unsigned()
                    ->defaultValue(0)->addComment('Id dự án')
                ->addColumn('assign_id')->setInt(11)->unsigned()->addComment('Id người nhận')
                ->addColumn('content_id')->setInt(11)->unsigned()->addComment('Id bài viết')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề bài viết')
                ->addColumn('grade')->setVarchar(1)->addComment('Loại bài A, B, C')
                ->addColumn('type')->setVarchar(32)->addComment('Thể loại: tin tức, giới thiệu')
                ->addColumn('structure')->setVarchar(20)->addComment('Bố cục nội dung')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('title','type'))->fullText()
                ->addIndex(array('grade','user_id','projects_id'))
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
         * Schema for Keywords & content requests relationship.
         * One keywords can have many requests, one content requests can be for
         * many keywords.
         */
            ->addTable('content_requests_keywords')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('content_requests_id')->setInt(11)->unsigned()->addComment('Id người nhận')
                ->addColumn('keywords_id')->setInt(11)->unsigned()->addComment('Id yêu cầu')
                ->addCreatedAt()
                ->addIndex(array('keywords_id','content_requests_id'))
                ->addForeignKey('content_requests_id', 'id', 'content_requests')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('keywords_id', 'id', 'keywords')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Content table, store data of content after content writer finished
         * writing and submit.
         */
            ->addTable('content')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()
                    ->defaultValue(0)->addComment('Id người viết')
                ->addColumn('projects_id')->setSmallInt(6)->unsigned()
                    ->defaultValue(0)->addComment('Id dự án')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tiêu đề bài viết')
                ->addColumn('grade')->setVarchar(1)->addComment('Loại bài A, B, C')
                ->addColumn('type')->setVarchar(32)->addComment('Thể loại: tin tức, giới thiệu')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('title','type'))->fullText()
                ->addIndex(array('grade','user_id','projects_id'))
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {

    }
}
