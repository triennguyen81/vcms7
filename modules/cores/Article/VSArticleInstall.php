<?php
/**
 * Class VSArticleInstall
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.6
 * @since VCMS 7.0, Article 1.0
 */

class VSArticleInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Bài viết');
        $this->_setDescription('Chức năng quản lý Bài viết.');
        $this->_setClass($this);
        $this->_setVersion('1.6.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies(['Category', 'Admin', 'Log', 'Profile']);
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bài viết', 'article')->setIcon('newspaper-o')
            ->addMenu('Danh mục', 'category/index/article')->setIcon('folder-o')
            ->addMenu('Danh sách', 'article/index')->setIcon('list')
            ->addMenu('Cấu hình', 'setting/article')->setIcon('cog');

        // Adding settings

        // Table schema
        $this->_installerData
        ->addVersion('1.0')
            ->addTable('articles')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Bài viết')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug Bài viết')
                ->addColumn('intro')->setVarchar(512)->addComment('Intro Bài viết')
                ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề Bài viết')
                ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa Bài viết')
                ->addColumn('description')->setVarchar(1024)->addComment('Thẻ meta mô tả')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('slug')->unique()

        ->addVersion('1.1')->addTable('articles')
            ->addColumn('published_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian hiển thị')
            ->addColumn('author_id')->setInt(11)->unsigned()->addComment('Id người post')
        ->addVersion('1.2')->addTable('articles')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Bài viết')
        ->addVersion('1.3')->addTable('article_data')
                ->addColumn('articles_id')->setInt(11)->unsigned()->notNull()
                ->addColumn('key')->setVarchar(50)->notNull()->addComment('Key của dữ liệu mở rộng')
                ->addColumn('value')->setText()->addComment('Giá trị của dữ liệu mở rộng')
                ->addIndex(['articles_id', 'key'])->unique()
                ->addForeignKey('articles_id', 'id', 'articles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.4')
            ->addTable('articles_objects')
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng chứa bài viết liên quan')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng chứa bài viết liên quan')
                ->addColumn('article_id')->setInt(11)->notNull()->unsigned()->addComment('ID bài viết liên quan')
                ->addIndex(['article_id', 'object_type', 'object_id'])->unique()
                ->addForeignKey('article_id', 'id', 'articles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.5')
            ->dropTable('article_data')
            ->addTable('article_tracking')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('article_id')->setInt(11)->unsigned()->addComment('Id bài viết')
                ->addColumn('views')->setMediumInt(8)->unsigned()->notNull()->defaultValue(0)->addComment('Số lượt xem')
                ->addColumn('date')->setDate()->addComment('Ngày')
                ->addIndex('article_id')
                ->addIndex('date')
                ->addIndex(['article_id', 'date'])->unique()
                ->addForeignKey('article_id', 'id', 'articles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.5.1')
            ->addTable('articles')
                ->modifyColumn('description')->setVarchar(160)->addComment('Thẻ meta mô tả')
        ->addVersion('1.5.2')
            ->addTable('articles')
                // This update because Google now allow longer meta description
                ->modifyColumn('description')->setVarchar(320)->addComment('Thẻ meta mô tả')
        ->addVersion('1.5.3')
            ->addTable('articles')
                ->addIndex(['slug','lang'])->unique()
                // Some how this conflict with some version
                // ->dropIndex('slug')
        ->addVersion('1.6')
            ->addTable('archieved_articles')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('article_id')->setInt()->unsigned()->addComment('Id bài viết')
                ->addColumn('log_id')->setBigInt()->unsigned()->addComment('Id log')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Bài viết')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug Bài viết')
                ->addColumn('intro')->setVarchar(1024)->addComment('Intro Bài viết')
                ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề Bài viết')
                ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa Bài viết')
                ->addColumn('description')->setVarchar(320)->addComment('Thẻ meta mô tả')
                ->addCreatedAt()
                ->addIndex('log_id')
                ->addIndex('article_id')
                ->addForeignKey('article_id', 'id', 'articles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('log_id', 'id', 'logs')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.6.1')
            ->addTable('articles')
                ->addColumn('author_profile_id')->setInt()->unsigned()->addComment('Id profile tác giả')
                ->addForeignKey('author_profile_id', 'id', 'profiles')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function initData()
    {
        // Some default settings
        VSSetting::s('article_fileinput_show_image', 1);
    }
}
