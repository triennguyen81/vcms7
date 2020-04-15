<?php
/**
 * Class VSRestInstall
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSRestInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Rest');
        $this->_setDescription('Module quản lý hệ thống REST.');
        $this->_setClass($this);
        $this->_setVersion('1.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Language');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Rest','rest')->setIcon('cloud-upload');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
        /**
         * Table store REST account. One rest account will have API key and name.
         */
            ->addTable('rests')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment('Tên hệ thống truy cập')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả hệ thống')
                ->addColumn('secure')->setVarchar(32)->addComment('Mã bảo mật')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('name')->fullText()
                ->addIndex('secure')->fullText()
        /**
         * Table store list of website using REST. Each REST account can have many website.
         */
            ->addTable('rest_sites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('rest_id')->setInt(11)->unsigned()->addComment('Rest id')
                ->addColumn('address')->setVarchar(255)->addComment('Đường dẫn website')
                ->addColumn('ip_address')->setVarchar(45)->addComment('Ip website')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('rest_id', 'id', 'rests')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('rest_id','address')
                ->addIndex('address','ip_address')->fullText()
        /**
         * Table store allowed path for each website
         */
            ->addTable('rest_permissions')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('path')->setVarchar(255)->addComment('Đường dẫn REST cho phép')
                ->addColumn('site_id')->setInt(11)->unsigned()->addComment('Website tương ứng')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('site_id', 'id', 'rest_sites')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store logs from request to REST.
         */
            ->addTable('rest_logs')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('code')->setInt(11)->unsigned()->addComment('Mã log')
                ->addColumn('called_path')->setVarchar(255)->addComment('Đường dẫn REST được gọi')
                ->addColumn('message')->setVarchar(255)->addComment('Chi tiết logs')
                ->addColumn('address')->setVarchar(255)->addComment('Đường dẫn website')
                ->addColumn('ip_address')->setVarchar(45)->addComment('Ip website')
                ->addCreatedAt()
                ->addIndex('code')
                ->addIndex('ip_address','address','message')->fullText()
        ->addVersion('1.0.1')
            ->addTable('rest_logs')
                ->modifyColumn('message')->setVarchar(2048)->addComment('Chi tiết logs')
        ;

        parent::_init();
    }

    public function initData() {

    }
}
