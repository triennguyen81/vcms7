<?php
/**
 * Class VSVideoInstall
 * @category Module
 * @package Video
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSVideoInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Video');
        $this->_setDescription('Chức năng quản lý Video.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Video', 'video')->setIcon('youtube-play')
            ->addMenu('Danh mục', 'category/index/video')->setIcon('folder-o')
            ->addMenu('Danh sách', 'video/index')->setIcon('list');

        // Adding settings

        // Table schema
        $this->_installerData
        ->addVersion('1.0')
            ->addTable('videos')
                ->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug')
                ->addColumn('intro')->setVarchar(512)->addComment('Intro')
                ->addColumn('content')->setText()->addComment('Nội dung')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề')
                ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa')
                ->addColumn('description')->setVarchar(1024)->addComment('Thẻ meta mô tả')
                ->addColumn('language')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addColumn('views')->setInt()->notNull()->defaultValue(0)->addComment('Lượt xem')
                ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự')
                ->addColumn('url')->setVarchar(1024)->addComment('Đường dẫn')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('slug')->unique()
        ;
        parent::_init();
    }

    public function initData()
    {
    }
}
