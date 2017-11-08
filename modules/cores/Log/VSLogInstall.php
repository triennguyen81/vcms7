<?php
/**
 * Class VSLogInstall
 */

class VSLogInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Quản lý log');
        $this->_setDescription('Chức năng quản lý thông tin truy cập');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('visitors')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('ip')->setVarchar(50)->notNull()->addComment('IP truy cập')
                ->addColumn('count_access')->setBigInt()->unsigned()->notNull()->defaultValue(1)->addComment('Đếm số lần truy cập của ip tương ứng')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('ip')->unique()
        /*->addTable('visitor_logs')->setPrimaryKey('id')->setBigInt()->unsigned()
        ->addColumn('ip')->setVarchar(50)->notNull()->addComment('IP truy cập')
        ->addColumn('real_uri')->setText()->notNull()->addComment('Đường dẫn thực của truy cập')
        ->addColumn('vs_uri')->setVarchar(255)->notNull()->addComment('Đường dẫn VS')
        ->addColumn('user_agent')->setText()->notNull()->addComment('User agent')
        ->addCreatedAt()
        ->addForeignKey('ip', 'ip', 'visitors')->fkDelete('CASCADE')->fkUpdate('CASCADE')*/

        ;
        parent::_init();
    }

    public function initData()
    {

    }
}
