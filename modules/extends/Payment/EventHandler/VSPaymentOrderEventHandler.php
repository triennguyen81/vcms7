<?php
/**
 * Class VSPaymentOrderEventHandler
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.4
 */

class VSPaymentOrderEventHandler extends VSEventHandler implements VSEventHandlerInterface
{
    public function __construct()
    {
        parent::__construct();
    }

    public function init()
    {
        VSEvent::listen('Order/payment', 'VSPaymentOrderEventHandler::loadPayment');
    }

    /**
     * Loading neccessary info for payment page
     *
     * @return void
     */
    public static function loadPayment() {
        // Get current login user
        $user = VSUserLoginHandler::check();
        // Load payment profile
        $modelPayment = VSModel::load('Payment');
        $modelPayment->start();
        $payment = $modelPayment->getByUser($user, true);
        $modelPayment->end();
        // Load user saved cards
        $modelCard = VSModel::load($modelPayment, 'StripeCard');
        $modelCard->loadByStripe($payment->object());
        
        $view = VSView::getInstance();
        $view->addGlobal('payment', $payment);
    }
}
