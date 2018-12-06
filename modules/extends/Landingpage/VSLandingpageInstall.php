<?php
/**
 * Class VSLandingpageInstall
 * @category Module
 * @package Landingpage
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.1
 */
class VSLandingpageInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Landing page');
        $this->_setDescription('Module quản lý các site vận hành Landing page');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.1'); // Compatible version of CMS
        // $this->_setDependencies('File');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Landing page', 'landingpage')->setIcon('paste');
        // Adding settings
        // Table schema

        $this->_installerData->addVersion('1.0')
            ->addTable('landing_pages')->setPrimaryKey('id')->setMediumInt()->unsigned()
                ->addColumn('title')->setVarchar(64)->notNull()->addComment('Tên page')
                ->addColumn('description')->setVarchar(320)->addComment('Mô tả')
                ->addColumn('domain')->setVarchar(1024)->addComment('Tên miền vận hành')
                ->addColumn('theme')->setVarchar(64)->addComment('Folder theme')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ;

        parent::_init();
    }

    public function initData()
    {
    }

}
