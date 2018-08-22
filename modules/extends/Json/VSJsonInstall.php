<?php
/**
 * Class VSJsonInstall
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */
class VSJsonInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('JSON');
        $this->_setDescription('Module quản lý xử lý dữ liệu JSON.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Language');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // $this->addMenu('Rest','rest')->setIcon('cloud-upload');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')

        ;

        parent::_init();
    }

    public function initData() {

    }
}
