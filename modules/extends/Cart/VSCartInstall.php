<?php
/**
 * Class VSCartInstall
 */

class VSCartInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản lý giỏ hàng");
        $this->_setDescription("Module quản lý Giỏ hàng");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        //$this->_setDependencies('Category');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // $this->addMenu('Giỏ hàng', 'cart')->setIcon('cart');
        // Adding settings
        // Table schema

        parent::_init();
    }

    public function createData()
    {

    }

}
