<?php
/**
 * Class VSWaterSystemInstall
 * @category Library
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Environment 1.0
 */

class VSWaterSystemInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Hệ thống nước');
        $this->_setDescription('Module quản lý thông tin chỉ số hệ thống nước, nước thải');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // $this->addMenu('Email nhận tin', 'email')->setIcon('envelope-o')
        // ->addMenu('Danh sách', 'email/index')->setIcon('envelope-o')
        // ->addMenu('Danh mục', 'category/module/supportonline')->setIcon('list')
        ;

        // Table schema
        $this->_installerData->addVersion('1.0');
            // ->addTable('emails')
            // ->setPrimaryKey('id')->setInt(11)->unsigned()
            // ->addColumn('name')->setVarchar(255)->addComment('Tên khách hàng')
            // ->addColumn('email')->setVarchar(255)->notNull()->addComment('Email khách hàng')
            // ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại của khách hàng')
            // ->addStatus()->addCreatedAt()->addUpdatedAt();
        parent::_init();
    }

    public function initData()
    {

    }
}
