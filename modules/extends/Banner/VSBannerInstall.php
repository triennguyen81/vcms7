<?php
/**
 * Class VSProductInstall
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
        $this->_setTitle("Quản trị Banner");
        $this->_setDescription("Module quản lý Banner");
        $this->_setClass($this);
        $this->_setVersion("1.2"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        //$this->_setDependencies('Category');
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

        $this->_installerData->setVersion("1.0")
            ->addTable('banners')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tên Banner')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addColumn('order')->setInt(10)->defaultValue(0)->notNull()->addComment('Thứ tự Banner')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fullText()

            ->setVersion("1.1")->addTable('banners')
            ->addColumn('key')->setVarchar(255)->notNull()->addComment('Mã Banner')

            ->setVersion("1.2")->addTable('banners')
            ->addColumn('url')->setText()->addComment('Banner link URL');
        parent::_init();
    }

    public function createData()
    {

    }

}
