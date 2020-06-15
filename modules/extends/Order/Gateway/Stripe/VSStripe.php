<?php
/**
 * Class VSStripe
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 */

require_once VS_EXTEND_PATH.'Payment'.DS.'Libraries'.DS.'VSPaymentStripe'.PHP_EXT;

class VSStripe extends VSPaymentGateway implements VSGatewayInterface
{
    private static $__instance = null;

    public function ipnProcess(VSOrderPublicController $controller)
    {
        $payload = VSJson::input();
        $event = VSPaymentStripe::createEvent($payload)->getEvent();
        
        if(null === $event) {
            // Unexpected event type
            echo 'Unhandled error';
            http_response_code(400);
            exit();
        }

        switch($event->type) {
            case 'charge.refunded':
                echo 'Refunded';
                break;
                
            default:
            // Unexpected event type
            http_response_code(400);
            exit();
        }
    
        http_response_code(200);
    }

    /**
     * Process response data from Stripe and response to end-users.
     * @param  VSOrderPublicController $controller
     * @return VSOrderEntity
     */
    public function finalize(VSOrderPublicController $controller)
    {
        $orderCode = $controller->request->vs(3);
        $order     = $this->checkOrder($controller, $orderCode);

        $data = [
            'payment_type' => VSPaymentType::STRIPE,
            'status'       => VSOrderStatus::PENDING_PAID,
        ];

        $controller->model->edit($order->getId(), $data);
        $order->setPaymentType(VSPaymentType::STRIPE);
        $order->setStatus(VSOrderStatus::PENDING_PAID);

        return $order;
    }

    /**
     * Process the payment and send to gateway.
     * @param  VSOrderPublicController $controller
     */
    public function process(VSOrderPublicController $controller)
    {
        $data = $controller->request->post();
        // Getting user payment profile
        $user = VSUserLoginHandler::check();
        $modelPayment = VSModel::load('Payment');
        $modelPayment->start();
        $payment = $modelPayment->getByUser($user, true);
        $modelPayment->end();
        
        $modelCard = VSModel::load($modelPayment, 'StripeCard');
        // If user selected card
        if(is_numeric($data['card'])) {
            $card = $modelCard->getById($payment->object(), $data['card']);
            if(null === $card) {
                throw new VSException('Card you selected does not exist', 'order_payment_stripe_card_not_existed');
            }

            $stripe = VSPaymentStripe::getInstance()->loadCustomer($payment->object())->loadCard($card);
        }
        elseif(is_array($data['card'])) {
            // Parsing credit card data
            $dataCard = $data['card'];
            $expire = VSString::explode($dataCard['expire']);
            $dataCard['state'] = $dataCard['region'];
            $dataCard['exp_month'] = $expire[0];
            $dataCard['exp_year'] = $expire[1];


            // Charging by input card
            $stripe = VSPaymentStripe::createCardToken($payment, $dataCard)->createCardByToken();
            $card = $stripe->getCard();
            // Save card for later charge
            $modelCard->start();
            $cardId = $modelCard->add([
                'stripe_id' => $payment->object()->getId(),
                'card_id' => $card->id,
                'brand' => $card->brand,
                'last_4' => $card->last4,
                'is_default' => $modelCard->hasCard($payment->object()->getId())?0:1
            ]);
            $modelCard->end();

            $card = $modelCard->getItem($cardId);
        }
        else {
            throw new VSException('Card input invalid', 'order_payment_stripe_card_invalid');
        }

        // Get order id from url
        $orderId = intval($controller->request->vs(2));
        // Get last checking out
        $order = $controller->model->getLastCheckingOut($orderId);
        $charge = $stripe->createChargeByCard($order)->getCharge();


        // Load charge model to save charge
        $modelCharge = VSModel::load($modelPayment,'StripeCharge');
        $modelCharge->start();
        $modelCharge->add([
            'order_id' => $order->getId(),
            'card_id' => $card->getId(),
            'charge_id' => $charge->id,
            'description' => 'Charge user '.$user->name().' <'.$user->getEmail().'> $'.
                number_format($order->getTotal(),2).' for order #'.$order->getCode()
        ]);
        $modelCharge->end();
        
        VSRedirect::to('order/paymentreturn/Stripe/' . $order->getCode());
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

    private function __construct()
    {
    }
}
