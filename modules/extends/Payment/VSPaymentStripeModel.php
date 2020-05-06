<?php
/**
 * Class VSPaymentStripeModel
 * @category Module
 * @package Payment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.4
 */

require_once __DIR__.DS.'Libraries'.DS.'VSPaymentStripe'.PHP_EXT;

class VSPaymentStripeModel extends VSModelBackend
{
    protected $_tableName          = TABLE_PREFIX . 'payment_stripe';
    protected $_primaryKey         = 'payment_stripe_id';
    protected $_fieldPrefix        = 'payment_stripe_';

    /**
     * Load Stripe entity by specified payment.
     *
     * @param VSPaymentEntity $payment
     * @return VSPaymentStripeEntity
     */
    public function loadByPayment(VSPaymentEntity $payment = null):?VSPaymentStripeEntity {
        $data = $this->first([], [
            $this->_fieldPrefix.'payment_id' => $payment->getId()
        ]);
        
        if(empty($data)) return null;
        
        $stripe = $this->parseEntity($data);
        $payment->setObject($stripe);
        
        return $stripe;
    }

    /**
     * Override method of parent.
     *
     * @param array $data
     * @param array $options
     * @return void
     */
    public function add($data = [], $options = []) {
        if(empty($data['payment_id'])) {
            throw new VSException(__METHOD__.' - Payment id is empty to add stripe data');
        }

        // Creating stripe customer
        $customer = VSPaymentStripe::createCustomer($data['user'])->getCustomer();
        $data['customer_id'] = $customer->id;
        $stripeId = parent::add($data);

        return $stripeId;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }
}
