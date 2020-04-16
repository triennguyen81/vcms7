<?php
/**
 * Class VSCacheInstall
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */
class VSCacheInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Cache');
        $this->_setDescription('Module quản lý cache hệ thống.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Permission');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // $this->addMenu('Cache', 'cache')->setIcon('user');
        // Adding settings

        // Table schema
        $this->_installerData
            ->addVersion('1.0')
        ;

        parent::_init();
    }

    public function initData()
    {
        $modelPermission = VSModel::load('Permission');
        $modelPermission->add([
            'title'  => 'Quản lý cache hệ thống',
            'path'   => 'cache',
            'status' => 1
        ]);
    }
}
