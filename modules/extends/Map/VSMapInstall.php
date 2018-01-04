<?php
/**
 * Class VSMapInstall
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */
class VSMapInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Bản đồ');
        $this->_setDescription('Module quản lý bản đồ.');
        $this->_setClass($this);
        $this->_setVersion('1.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bản đồ', 'map')->setIcon('map');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('maps')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('lang')->setChar(5)->addComment('Mã ngôn ngữ')
                ->addColumn('key')->setVarchar(32)->addComment('Khoá')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề bản đồ')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả địa điểm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('key')
            ->addTable('map_markers')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề địa điểm')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả địa điểm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('maps_markers')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('map_id')->setSmallInt(6)->unsigned()->addComment('Id map')
                ->addColumn('marker_id')->setInt(11)->unsigned()->addComment('Id marker')
                ->addColumn('longitude')->setFloat()->addComment('Toạ độ X')
                ->addColumn('latitude')->setFloat()->addComment('Toạ độ Y')
                ->addForeignKey('map_id', 'id', 'maps')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('marker_id', 'id', 'map_markers')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('map_id')
        ->addVersion('1.0.1')
            ->addTable('map_markers')
                ->addColumn('url')->setVarchar(1024)->addComment('Đường dẫn liên kết')
        ;

        parent::_init();
    }

    public function initData() {
    }
}
