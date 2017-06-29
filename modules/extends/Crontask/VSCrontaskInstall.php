<?php
/**
 * Class VSCrontaskInstall
 * @category Module
 * @package Crontask
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCrontaskInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Vận hành chức năng theo lịch");
        $this->_setDescription("Module thiết lập vận hành định kỳ cho các chức năng trong VCMS.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.4"); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Cron Tasks', 'crontask')->setIcon('gears');
        // Adding settings

        /**
         * Schema.
         */
        $this->_installerData->setVersion("1.0")
            ->addTable('crontasks')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên tác vụ')
                ->addColumn('path')->setVarchar(255)->notNull()->addComment('Đường dẫn tác vụ')
                ->addColumn('key')->setVarchar(255)->notNull()->addComment('Khoá bảo mật')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('path'))->unique()
        ;
        parent::_init();
    }

    public function createData()
    {

    }
}
