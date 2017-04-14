<?php
/**
 * Class VSSlackInstall
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSSlackInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Slack");
        $this->_setDescription("Quản lý tài khoản và kết nối slack.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Admin');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Slack', 'slack')->setIcon('slack');
        // Adding settings
        // Table schema
        // Note folders
        $this->_installerData->setVersion("1.0")
            ->addTable('slack_accounts')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setVarchar(32)->addComment("ID User slack")
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment("Id VCMS admin")
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('user_id')
                ->addIndex('admin_id')
                ->addForeignKey('admin_id','id','admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ;
        parent::_init();
    }

    public function createData()
    {

    }

}
