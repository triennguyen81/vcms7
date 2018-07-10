<?php
/**
 * Class VSCOD
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCod extends VSPaymentGateway implements VSGatewayInterface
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

        $data = array(
            'payment_type' => VSPaymentType::COD,
            'status'       => VSOrderStatus::PENDING_COD,
        );

        $controller->model->edit($order->getId(), $data);
        $order->setPaymentType(VSPaymentType::COD);
        $order->setStatus(VSOrderStatus::PENDING_COD);

        return $order;
    }

    public function process(VSOrderPublicController $controller)
    {
        // Get order id from url
        $orderId = intval($controller->request->vs(2));
        // Get last checking out
        $order = $controller->model->getLastCheckingOut($orderId);
        VSRedirect::to("order/paymentreturn/Cod/" . $order->getCode());
    }
    public function ipnProcess(VSOrderPublicController $controller)
    {
    }
}
