<?php
/**
 * Class VSLocationInstall
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1.1
 * @since VCMS 7.5, Location 1.0
 */
class VSLocationInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Địa danh & Địa điểm');
        $this->_setDescription('Module quản lý khu vực địa lý, địa danh, địa điểm');
        $this->_setClass($this);
        $this->_setVersion('1.1.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Vị trí & Địa điểm', 'location')->setIcon('globe');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.1')
            ->addTable('location_areas')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Danh mục')
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Danh mục trái')
                ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Danh mục phải')
                ->addColumn('key')->setVarchar(32)->addComment('Khóa Danh mục')
                ->addColumn('longitude')->setFloat()->addComment('Toạ độ X')
                ->addColumn('latitude')->setFloat()->addComment('Toạ độ Y')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Danh mục')
                ->addColumn('slug')->setVarchar(128)->notNull()->addComment('Slug Danh mục')
                ->addColumn('intro')->setVarchar(1024)->addComment('Intro Danh mục')
                ->addColumn('title_tag')->setVarchar(255)->addComment('Tag tiêu đề Danh mục')
                ->addColumn('meta_keyword')->setVarchar(255)->addComment('Từ khóa Danh mục')
                ->addColumn('meta_description')->setVarchar(255)->addComment('Mô tả Danh mục')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('parent_id', 'left', 'right', 'slug'))
                ->addIndex(array('key'))
                ->addIndex('title')->fullText()
            ->addTable('locations')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('longitude')->setFloat()->addComment('Toạ độ X')
                ->addColumn('latitude')->setFloat()->addComment('Toạ độ Y')
                ->addIndex(array('object_type','object_id'))
                ->addIndex('address')->fullText()
                ->addIndex(array('longitude','latitude'))
            ->addTable('locations_areas')
                ->addColumn('location_id')->setInt(11)->unsigned()->addComment('Id địa điểm')
                ->addColumn('area_id')->setInt(11)->unsigned()->addComment('Id khu vực')
                ->addIndex('area_id')
                ->addIndex('location_id')
                ->addIndex(array('location_id','area_id'))
                ->addForeignKey('area_id', 'id', 'location_areas')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('location_id', 'id', 'locations')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1.1')
            ->addTable('location_areas')
                ->addColumn('path')->setVarchar(128)->addComment('Đường dẫn khu vực')
                ->addIndex(array('path','left','right'), 'suggest')

        ;

        parent::_init();
    }

    public function initData() {
    }
}
