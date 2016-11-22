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
                ->addColumn('amount')->setInt()->unsigned()->notNull()->defaultValue(0)->addComment('Số lượng điểm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('user_id')->unique()
                ->addForeignKey('user_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            /**
             * Table log coin using for each order of users
             */
            ->addTable('coin_usings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment("Tài khoản người dùng")
                ->addColumn('order_id')->setInt(11)->unsigned()->addComment("Đơn hàng giao dịch")
                ->addColumn('amount')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment("Số coin đang sử dụng trong giao dịch")
                ->addIndex(array('user_id','order_id'))->unique()
            /**
             * User's coin account history
             */
            ->addTable('coin_logs')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment("Tài khoản người dùng")
                ->addColumn('order_id')->setInt(11)->unsigned()->addComment("Đơn hàng giao dịch")
                ->addColumn('message')->setVarchar(512)->addComment("Thông tin log")
                ->addColumn('income')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment("Số điểm nhận")
                ->addColumn('outcome')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment("Số điểm sử dụng")
                ->addColumn('balance')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment("Còn lại sau giao dịch")
                ->addCreatedAt()
                ->addIndex(array('user_id','order_id'))->unique()
                ->addForeignKey('user_id','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ;
        parent::_init();

    }
    public function createData()
    {
        VSSetting::s('coin_value_to_coin','10000'); // 10,000 vnđ => 1 coin
        VSSetting::s('coin_min_to_earn','100000'); // Min value to start earning coin
        VSSetting::s('coin_to_value','5'); // 1 coin => 5vnđ
    }
}
