<?php
/**
 * Class VSPaymentStripe
 * @category Module
 * @package Payment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.4
 */

 class VSPaymentStripe {
    private static $__instance = null;
    private $__stripe = null;
    private $__apiKey = '';
    private $__publicKey = '';

    private $__customer = null;

    private $__cardToken = null;
    private $__card = null;
    private $__charge = null;
    private $__event = null;

    public function getEvent() {
        return $this->__event;
    }
    
    public static function createEvent($payload = null) {
        try {
            $event = \Stripe\Event::constructFrom($payload);
        }
        catch(\UnexpedtedValueException $e) {
            // Invalid payload
            http_response_code(400);
            exit();
        }

        $instance  = self::getInstance();
        $instance->__event = $event;

        return $instance;
    }

    public function getCharge() {
        return $this->__charge;
    }

    /**
     * Create a charge by loaded card and customer.
     *
     * @return self
     */
    public function createChargeByCard(VSOrderEntity $order):self {
        if(null === $this->__customer || null === $this->__card) {
            throw new VSException(__METHOD__.' - Customer and card need to be loaded before create a charge');
        }
        $this->__charge = \Stripe\Charge::create([
            'amount' => $order->getTotal()*100,
            'source' => $this->__card, // obtained with Stripe.js
            'customer' => $this->__customer,
            'currency' => 'usd',
            'description' => VSSetting::s('global_website_name').' charge user '.
                $order->getBillingName().' <'.$order->getBillingEmail().'> $'.
                number_format($order->getTotal(),2).' for order #'.$order->getCode()
        ]);
        return $this;
    }

    public function getCard() {
        return $this->__card;
    }

    /**
     * Load stripe card by specified card entity.
     *
     * @param VSPaymentStripeCardEntity $card
     * @return self
     * @throws VSException
     */
    public function loadCard(VSPaymentStripeCardEntity $card):self {
        if(null === $this->__customer) {
            throw new VSException(__METHOD__.' - Customer need to be loaded to load card');
        }

        $this->__card = \Stripe\Customer::retrieveSource(
            $this->__customer->id,
            $card->getCardId()
        );

        return $this;
    }

    public function createCardByToken() {
        $this->__card = \Stripe\Customer::createSource(
            $this->__customer->id,
            ['source' => $this->__cardToken]
          );

        return $this;
    }

    /**
     * Load customer by specified Stripe account.
     * Need to check if customer is deleted. @see https://stripe.com/docs/api/customers/retrieve
     *
     * @param VSPaymentStripeEntity $paymentStripe
     * @return self
     */
    public function loadCustomer(VSPaymentStripeEntity $paymentStripe):self {
        $this->__customer = \Stripe\Customer::retrieve($paymentStripe->getCustomerId());

        return $this;
    }

    public function getCardToken() {
        return $this->__cardToken;
    }

    public static function createCardToken(VSPaymentEntity $payment, $data = []) {
        $instance = self::getInstance();

        $instance->__cardToken = \Stripe\Token::create([
            'card' => [
                'number' => $data['number'],
                'exp_month' => $data['exp_month'],
                'exp_year' => $data['exp_year'],
                'cvc' => $data['cvv'],
                'name' => $data['name'],
                'address_line1' => $data['address'],
                'address_city' => $data['city'],
                'address_state' => $data['state'],
                'address_zip' => $data['zipcode'],
                'address_country' => $data['country']
            ]
        ]);
        
        $instance->loadCustomer($payment->object());

        return $instance;
    }

    public static function getPublicKey() {
        return self::getInstance()->__publicKey;
    }

    public static function intent(VSPaymentEntity $payment) {
        if(empty($payment->object())) {
            throw new VSException(__METHOD__.' - Unidentified payment object to setup payment intent');
        }

        $object = $payment->object();

        if(empty($object->getCustomerId())) {
            throw new VSException(__METHOD__.' - Customer id is empty to create payment intent');
        }

        $instance = self::getInstance();

        $intent = \Stripe\PaymentIntent::create([
            'amount' => 100,
            'currency' => 'usd',
            'customer' => $object->getCustomerId()
        ]);

        return $intent;
    }

    /**
     * Retrieve current customer
     *
     * @return void
     */
    public function getCustomer() {
        return $this->__customer;
    }

    /**
     * Creating stripe customer
     *
     * @return self
     */
    public static function createCustomer(VSUserEntity $user = null):self {
        $instance = self::getInstance();
        
        $dataCustomer = [];
        if(null !== $user) {
            $dataCustomer = [
                'name' => $user->name(),
                'phone' => $user->getPhone(),
                'email' => $user->getEmail(),
                'description' => 'Customer created on '.VSSetting::s('global_website_name')
            ];
        }

        $instance->__customer = \Stripe\Customer::create($dataCustomer);
        
        return $instance;
    }

    private function __init() {
        $this->__apiKey = VSSetting::s('payment_stripe_api_key', 'sk_test_BzNE7h8o3XghG5staXUtZYFo00twzTRwmt');
        $this->__publicKey = VSSetting::s('payment_stripe_public_key', 'pk_test_q7tcykuGsUjptj0VocelviwL00iqt0xWcs');
        // Set your secret key. Remember to switch to your live secret key in production!
        // See your keys here: https://dashboard.stripe.com/account/apikeys
        \Stripe\Stripe::setApiKey($this->__apiKey);
    }

     /**
     * getInstance
     * @return $instance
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
        $this->__init();
    }
 }