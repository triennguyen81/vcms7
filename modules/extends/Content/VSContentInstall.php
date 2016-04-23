<?php
/**
 * Class VSContentInstall
 * @category Module
 * @package Content
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $this->_setDependencies('Project','Admin','File','Label');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Content','content')->setIcon('file-word-o')
            ->addMenu("Yêu cầu bài viết",'content/request')->setIcon('paper-plane')
            ->addMenu("Danh sách yêu cầu",'content/requestlist')->setIcon('th-list')
            ->addMenu("Loại bài viết",'ctype')->setIcon('language');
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
                ->addColumn('grade_id')->setInt(11)->unsigned()->addComment('Loại bài A, B, C')
                ->addColumn('assign_id')->setInt(11)->unsigned()->addComment('Id người nhận')
                ->addColumn('contents_id')->setInt(11)->unsigned()->addComment('Id bài viết')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề bài viết')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex(array('user_id','projects_id'))
                ->addIndex(array('assign_id','grade_id'))
                ->addIndex('grade_id')
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                //->addForeignKey('user_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('grade_id', 'id', 'labels')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
         * Schema for Keywords & content requests relationship.
         * One keywords can have many requests, one content requests can be for
         * many keywords.
         */
            ->addTable('content_requests_keywords')
                ->addColumn('content_requests_id')->setInt(11)->unsigned()->addComment('Id yêu cầu')
                ->addColumn('keywords_id')->setInt(11)->unsigned()->addComment('Id yêu cầu')
                ->addColumn('main')->setTinyInt(1)->unsigned()->addComment('Từ khoá chính')
                ->addIndex(array('keywords_id','content_requests_id'))
                ->addForeignKey('content_requests_id', 'id', 'content_requests')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('keywords_id', 'id', 'keywords')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Content table, store data of content after content writer finished
         * writing and submit.
         */
            ->addTable('contents')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()
                    ->defaultValue(0)->addComment('Id người viết')
                ->addColumn('projects_id')->setSmallInt(6)->unsigned()
                    ->defaultValue(0)->addComment('Id dự án')
                ->addColumn('grade_id')->setVarchar(1)->addComment('Loại bài A, B, C')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tiêu đề bài viết')
                ->addColumn('intro')->setVarchar(512)->notNull()->addComment('Mô tả bài viết')
                ->addColumn('content')->setText()->addComment('Nội dung bài viết')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('title','intro'))->fullText()
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                // ->addForeignKey('user_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('grade_id', 'id', 'labels')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
         * Title suggestion schema
         */
            ->addTable('content_title_suggests')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()
                    ->defaultValue(0)->addComment('Id người viết')
                ->addColumn('contents_id')->setInt(11)->unsigned()
                    ->defaultValue(0)->addComment('Id dự án')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tiêu đề bài viết')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('contents_id')
                ->addForeignKey('contents_id', 'id', 'contents')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                // ->addForeignKey('user_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {
        $virtualModel = VSModel::getInstance()->load('Virtual');
        $virtualModel->add(array(
            'virtuals_name' => "Loại bài viết",
            'virtuals_into' => "Phân loại chất lượng bài viết",
            'virtuals_class' => "ctype",
            'virtuals_parent_class' => "Label",
            'virtuals_status' => 1
        ),false);
    }
}
