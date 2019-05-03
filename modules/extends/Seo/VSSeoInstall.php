<?php
/**
 * Class VSSeoInstall
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 */

class VSSeoInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Search Engine Optimization');
        $this->_setDescription('Chức năng hỗ trợ tối ưu hoá cỗ máy tìm kiếm.');
        $this->_setClass($this);
        $this->_setVersion('1.2.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Setting');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('SEO', 'seo')->setIcon('search');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('seo')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('language_id')->setTinyInt(3)->unsigned()->notNull()->addComment('Id ngôn ngữ')
                ->addColumn('path')->setVarchar(255)->notNull()->addComment('Đường dẫn trang web')
                ->addColumn('title')->setVarchar(70)->addComment('Title tag')
                ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả')
                ->addIndex(array('language_id', 'path'))->unique()
        ->addVersion('1.1')
            ->addTable('seo_hreflangs')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('language_code')->setVarchar(8)->notNull()->addComment('Mã ngôn ngữ')
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('Id đối tượng ngôn ngữ mặc định')
                ->addColumn('alternative_id')->setInt(11)->unsigned()->notNull()->addComment('Id đối tượng alternative')
                ->addIndex(['object_type', 'object_id'])
                ->addIndex(['object_type', 'alternative_id'])
        ->addVersion('1.2')
            ->addTable('seo_remove_urls')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt()->addComment('Id admin')
                ->addColumn('path')->setVarchar(255)->notNull()->addComment('Đường dẫn trang web')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('path')
        ->addVersion('1.2.1')
            ->addTable('seo_remove_urls')
                ->addColumn('google_status')->setTinyInt()->unsigned()->defaultValue(0)->addComment('Status request Google')
                ->addIndex('google_status')
        ;

        parent::_init();
    }

    public function initData()
    {
    }
}
