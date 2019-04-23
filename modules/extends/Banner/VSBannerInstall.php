<?php
/**
 * Class VSBannerInstall
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.4.1
 * @since VCMS 7.0, Banner 1.0
 */
class VSBannerInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Quản trị Banner');
        $this->_setDescription('Module quản lý Banner');
        $this->_setClass($this);
        $this->_setVersion('1.4.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.2'); // Compatible version of CMS
        $this->_setDependencies('File');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Banner', 'banner')->setIcon('image');
        // Adding settings
        // Table schema

        $this->_installerData->addVersion('1.0')
            ->addTable('banners')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tên Banner')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addColumn('order')->setInt(10)->defaultValue(0)->notNull()->addComment('Thứ tự Banner')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
        ->addVersion('1.1')->addTable('banners')
                ->addColumn('key')->setVarchar(255)->notNull()->addComment('Mã Banner')
        ->addVersion('1.2')->addTable('banners')
                ->addColumn('url')->setText()->addComment('Banner link URL')
        ->addVersion('1.3')
            ->addTable('banners')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả về banner')
                ->dropColumn('url')
            ->addTable('banner_images')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('banner_id')->setInt(11)->unsigned()->addComment('Id banner')
                ->addColumn('file_id')->setInt(11)->unsigned()->addComment('Id file hình')
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề hình')
                ->addColumn('description')->setVarchar(512)->addComment('Mô tả hình')
                ->addColumn('alt')->setVarchar(128)->addComment('Thuộc tính alternative')
                ->addColumn('from')->setDateTime()->addComment('Thời gian bắt đầu xuất hiện')
                ->addColumn('to')->setDateTime()->addComment('Thời gian kết thúc hiển thị')
                ->addColumn('order')->setSmallInt(6)->unsigned()->addComment('Thứ tự hình ảnh')
                ->addColumn('url')->setVarchar(255)->addComment('Đường dẫn liên kết')
                ->addIndex('banner_id')
                ->addForeignKey('banner_id', 'id', 'banners')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('file_id', 'id', 'files')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.4')
            ->addTable('banners')
                ->addColumn('width')->setSmallInt(5)->unsigned()->addComment('Chiều rộng hiển thị')
                ->addColumn('height')->setSmallInt(5)->unsigned()->addComment('Chiều cao hiển thị')
        ->addVersion('1.4.1')
            ->addTable('banners')
                ->addIndex(['lang', 'key'])->unique()
        ->addVersion('1.4.2')
            ->addTable('banners')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Thẻ HTML Title')
                ->addColumn('meta_keyword')->setVarchar(255)->addComment('Từ khóa Bài viết')
                ->addColumn('meta_description')->setVarchar(320)->addComment('Thẻ meta mô tả')
        ;

        parent::_init();
    }

    public function initData()
    {
        // Some default settings
        VSSetting::s('banner_fileinput_show_image', 1);
        VSSetting::s('banner_file_image_limit', 20);
    }

}
