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
        $this->_setTitle("Quản trị Bài viết");
        $this->_setDescription("Module quản lý Bài viết dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Category');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bài viết', 'article')->setIcon('newspaper-o')
            ->addMenu('Danh mục', 'category/module/article')->setIcon('folder-o')
            ->addMenu('Danh sách', 'article/index')->setIcon('list');

        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('articles')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('categories_id')->setInt(11)->unsigned()->notNull()->addComment('Id của Danh mục')
            ->addColumn('images_id')->setInt(11)->unsigned()->notNull()->addComment('Id của Hình ảnh')
            ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Bài viết')
            ->addColumn('slug')->setVarchar(128)->addComment('Slug Bài viết')
            ->addColumn('intro')->setVarchar(128)->addComment('Intro Bài viết')
            ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
            ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề Bài viết')
            ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa Bài viết')
            ->addColumn('description')->setVarchar(1024)->addComment('Mô tả Bài viết')
            ->addColumn('image')->setText()->addComment('Hình ảnh Bài viết')
            ->addColumn('image_title')->setVarchar(128)->addComment('Tiêu đề hình ảnh Bài viết')
            ->addColumn('image_description')->setVarchar(255)->addComment('Mô tả hình ảnh Bài viết')
            ->addColumn('image_alt')->setVarchar(128)->addComment('Alt hình ảnh Bài viết')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Bài viết')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('categories_id', 'images_id'))
            ->addIndex('title')->fullText()
            ->addIndex('slug')->unique()
        /*->addForeignKey('categories_id', 'id', 'categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addForeignKey('images_id', 'id', 'images')->fkDelete('CASCADE')->fkUpdate('CASCADE')*/
        ;
        parent::_init();
    }
}
