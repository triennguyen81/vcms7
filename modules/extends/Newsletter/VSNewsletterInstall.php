<?php
/**
 * Class VSNewsletterInstall
 */

class VSNewsletterInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị nội dung bản tin gửi mail");
        $this->_setDescription("Module quản lý nội dung bản tin gửi mail");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies(array('Category','Email'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Newsletter', 'newsletter')->setIcon('newspaper-o')
        ->addMenu('Email đăng ký', 'email')->setIcon('envelope-o')
        ->addMenu('Danh sách', 'newsletter/index')->setIcon('list')
        ->addMenu('Danh mục', 'category/index/newsletter')->setIcon('list-alt')
        ->addMenu('Cấu hình', 'setting/newsletter')->setIcon('cog')
        ;

        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('newsletters')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề')
                ->addColumn('intro')->setText()->addComment('Giới thiệu')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('newsletter_langs')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('newsletter_id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addIndex(array('newsletter_id','lang'))->unique()
                ->addForeignKey('newsletter_id', 'id', 'newsletters')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('newsletter_contents')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('newsletter_id')->setInt(11)->notNull()->unsigned()
                /*->addColumn('title')->setVarchar(255)->addComment('Tiêu đề')
                ->addColumn('link')->setText()->addComment('Liên kết URL')
                ->addColumn('time')->setVarchar(128)->addComment('Thời gian của nội dung')*/
                ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('newsletter_id', 'id', 'newsletters')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('newsletter_content_langs')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('newsletter_content_id')->setInt(11)->notNull()->unsigned()
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề')
                ->addColumn('link')->setText()->addComment('Liên kết URL')
                ->addColumn('time')->setVarchar(128)->addComment('Thời gian của nội dung')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addIndex(array('newsletter_content_id','lang'))->unique()
                ->addForeignKey('newsletter_content_id', 'id', 'newsletter_contents')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('newsletters_objects')
                ->addColumn('newsletter_id')->setInt(11)->notNull()->unsigned()->addComment('ID bản tin')
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng chứa bài viết liên kết với bản tin')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng chứa bài viết liên kết với bản tin')
                ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự')
                ->addIndex(array('newsletter_id', 'object_type', 'object_id'))->unique()
                ->addForeignKey('newsletter_id', 'id', 'newsletters')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ;
        parent::_init();
    }

    public function initData()
    {

    }
}
