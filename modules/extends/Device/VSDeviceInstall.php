<?php
/**
 * Class VSGcmInstall - Google Cloud Message
 */

class VSDeviceInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị thông tin đăng ký thiết bị");
        $this->_setDescription("Module quản trị thông tin đăng ký thiết bị");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // $this->addMenu('Thông tin liên hệ', 'contact')->setIcon('envelope');

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('device')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('real_id')->setVarchar(255)->notNull()->addComment('ID thật của thiết bị đăng ký')
                ->addColumn('registration_token')->setVarchar(255)->addComment('Token đăng ký của thiết bị được lưu trên third party')
                ->addColumn('platform')->setVarchar(20)->addComment('Nền tảng Hệ điều hành đang vận hành thiết bị tương ứng với ID đã đăng ký')
                ->addIndex('real_id')->unique()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
        ;

        parent::_init();
    }

    public function initData()
    {

    }
}
