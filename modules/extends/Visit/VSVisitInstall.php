<?php
/**
 * Class Visit
 * @category Module
 * @package Visit
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 *
 */

class VSVisitInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Thống kê truy cập');
        $this->_setDescription('Thống kê truy cập người dùng website');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thống kê truy cập', 'visit')->setIcon('area-chart');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('visits')->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id người dùng')
                ->addColumn('views')->setSmallInt()->unsigned()->defaultValue(1)->addComment('Số lần xem trang')
                ->addColumn('cookie')->setVarchar(64)->addComment('Cookie người dùng')
                ->addColumn('ip')->setVarchar(39)->addComment('Ip người dùng')
                ->addColumn('user_agent')->setText()->addComment('UA trình duyệt')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('cookie')
            ->addTable('visit_pages')->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('visit_id')->setBigInt()->unsigned()->addComment('Id visit')
                ->addColumn('path')->setText()->addComment('Đường dẫn truy cập')
                ->addColumn('method')->setVarchar(7)->addComment('Phương thức')
                ->addForeignKey('visit_id', 'id', 'visits')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addIndex('visit_id')
        ;

        parent::_init();
    }

    public function initData()
    {

    }
}
