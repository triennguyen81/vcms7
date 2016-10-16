<?php
/**
 * Class VSCoinInstall
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSCoinInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Điểm tín dụng");
        $this->_setDescription("Module quản lý điểm tín dụng thành viên trong hệ thống.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('User');
        parent::__construct();
    }

    public function init()
    {
        $this->addMenu('Điểm tín dụng', 'coin')->setIcon('bitcoin');

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('coins')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment("Tài khoản người dùng")
                ->addColumn('amount')->setInt()->addComment('Số lượng điểm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            ;
        parent::_init();

    }
    public function createData()
    {
        VSSetting::s('coin_value_to_coin','10000'); // 10,000 vnđ => 1 coin
        VSSetting::s('coin_min_to_earn','100000'); // Min value to start earning coincoin
        VSSetting::s('coin_to_value','5'); // 1 coin => 5vnđ
    }
}
