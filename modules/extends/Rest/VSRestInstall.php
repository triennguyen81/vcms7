<?php
/**
 * Class VSRestInstall
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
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
        $this->_setTitle("Rest");
        $this->_setDescription("Module quản lý hệ thống REST.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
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
        $this->_installerData->setVersion("1.0")
            ->addTable('rests')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment('Tên hệ thống truy cập')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả hệ thống')
                ->addColumn('secure')->setVarchar(32)->addComment('Mã bảo mật')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('name')->fullText()
                ->addIndex('secure')->fullText()
        // Sites
            ->addTable('rest_sites')
                ->addColumn('rests_id')->setInt(11)->unsigned()->addComment('Rest id')
                ->addColumn('address')->setVarchar(255)->addComment('Đường dẫn website')
                ->addColumn('ip_address')->setVarchar(45)->addComment('Ip website')
                ->addColumn('requests')->setInt(11)->addComment('Số lượng requests')
                ->addColumn('limit')->setInt(11)->addComment('Giới hạn requests')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('rests_id', 'id', 'rests')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('rests_id','address')
                ->addIndex('address','ip_address')->fullText()
            ->addTable('rest_logs')
                ->addColumn('code')->setInt(11)->unsigned()->addComment('Mã log')
                ->addColumn('path')->setVarchar(255)->addComment('Chi tiết logs')
                ->addColumn('message')->setVarchar(255)->addComment('Chi tiết logs')
                ->addColumn('address')->setVarchar(255)->addComment('Đường dẫn website')
                ->addColumn('ip_address')->setVarchar(45)->addComment('Ip website')
                ->addCreatedAt()
                ->addIndex('code')
                ->addIndex('message','address','ip_address')->fullText()
        ;

        parent::_init();
    }

    public function createData() {

    }
}
