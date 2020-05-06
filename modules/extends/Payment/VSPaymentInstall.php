<?php
/**
 * Class VSOrderInstall
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.6.2
 * @since VCMS 7.0, Order 1.0
 */

class VSPaymentInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Cổng thanh toán');
        $this->_setDescription('Module quản lý các cổng thanh toán');
        $this->_setClass($this);
        $this->_setVersion('1.0.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies(['User', 'Order']);

        parent::__construct();
    }

    public function init()
    {
        // // Adding menu
        // $this->addMenu('Đơn hàng', 'order')->setIcon('credit-card');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('user_payments')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id user')
                ->addColumn('gateway_object')->setVarchar(32)->addComment('Cổng thanh toán')
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('payment_stripe')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('payment_id')->setInt()->unsigned()->addComment('Id payment')
                ->addColumn('customer_id')->setVarchar(32)->addComment('Stripe customer id')
                ->addForeignKey('payment_id', 'id', 'user_payments')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('payment_stripe_cards')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('stripe_id')->setInt()->unsigned()->addComment('Stripe Id')
                ->addColumn('card_id')->setVarchar(32)->addComment('Stripe Card id')
                ->addColumn('brand')->setVarchar(32)->addComment('Thương hiệu')
                ->addColumn('last_4')->setSmallInt()->unsigned()->addComment('4 ký tự cuối thẻ')
                ->addColumn('is_default')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Card mặc định')
                ->addForeignKey('stripe_id', 'id', 'payment_stripe')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.0.1')
            ->addTable('payment_stripe_charges')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('order_id')->setInt()->unsigned()->addComment('Id đơn hàng')
                ->addColumn('card_id')->setInt()->unsigned()->addComment('Card id entity')
                ->addColumn('charge_id')->setVarchar(32)->addComment('Charge id từ Stripe')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả')
                ->addForeignKey('order_id', 'id', 'orders')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('card_id', 'id', 'payment_stripe_cards')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function initData()
    {}
}
