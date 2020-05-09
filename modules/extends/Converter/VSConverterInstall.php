<?php
/**
 * Class VSConverterInstall
 * @category Module
 * @package Importer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSConverterInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Chuyển đổi dữ liệu');
        $this->_setDescription('Module quản lý chuyển đổi (convert) dữ liệu');
        $this->_setClass($this);
        $this->_setVersion('1.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // $this->_setDependencies('Product');
        // ->_setDependencies(['dep1','dep2']);

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Chuyển đổi dữ liệu', 'converter')->setIcon('database');
        // Adding settings
        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('converter')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('from_object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng chứa dữ liệu cần chuyển')
                ->addColumn('from_object_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng chứa dữ liệu cần chuyển')
                ->addColumn('to_object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng chứa dữ liệu đã chuyển xong')
                ->addColumn('to_object_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng chứa dữ liệu đã chuyển xong')
                ->addIndex(['from_object_type', 'from_object_id', 'to_object_type', 'to_object_id'])->unique()
        ->addVersion('1.1')
            ->addTable('convert_blogspots')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('url')->setVarchar(1024)->addComment('URL bài Blogspot')
        ;

        parent::_init();
    }

    public function initData()
    {

    }

    public function createData()
    {

    }
}
