<?php
/**
 * Class VSTransfer
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.3
 */

class VSTransfer extends VSPaymentGateway implements VSGatewayInterface
{
    private static $__instance = null;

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

    public function finalize(VSOrderPublicController $controller)
    {
        $orderCode = $controller->request->vs(3);
        $order     = $this->checkOrder($controller, $orderCode);

        $data = [
            'payment_type' => VSPaymentType::TRANSFER,
            'status'       => VSOrderStatus::PENDING_UNPAID,
        ];

        $controller->model->edit($order->getId(), $data);
        $order->setPaymentType(VSPaymentType::TRANSFER);
        $order->setStatus(VSOrderStatus::PENDING_UNPAID);

        return $order;
    }

    public function process(VSOrderPublicController $controller)
    {
        // Get order id from url
        $orderId = intval($controller->request->vs(2));
        // Get last checking out
        $order = $controller->model->getLastCheckingOut($orderId);
        VSRedirect::to('order/paymentreturn/Transfer/' . $order->getCode());
    }
    public function ipnProcess(VSOrderPublicController $controller)
    {
    }
}
