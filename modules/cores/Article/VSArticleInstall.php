<?php
/**
 * Class VSArticleInstall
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
        $this->_setTitle("Bài viết");
        $this->_setDescription("Chức năng quản lý Bài viết.");
        $this->_setClass($this);
        $this->_setVersion("1.3"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies(array('Category','Admin'));
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bài viết', 'article')->setIcon('newspaper-o')
            ->addMenu('Danh mục', 'category/index/article')->setIcon('folder-o')
            ->addMenu('Danh sách', 'article/index')->setIcon('list');

        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('articles')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Bài viết')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug Bài viết')
                ->addColumn('intro')->setVarchar(128)->addComment('Intro Bài viết')
                ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề Bài viết')
                ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa Bài viết')
                ->addColumn('description')->setVarchar(1024)->addComment('Mô tả Bài viết')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Bài viết')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('slug')->unique()
        ->setVersion("1.1")
            ->addTable('articles')
                ->addColumn('published_at')->setDateTime()->notNull()
                    ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian hiển thị')
                ->dropColumn('order','articles')
                ->addColumn('author_id')->setInt(11)->unsigned()
                ->addForeignKey('author_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData() {

    }
}
