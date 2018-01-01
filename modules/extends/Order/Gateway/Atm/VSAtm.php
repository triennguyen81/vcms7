<?php
/**
 * Class VSCOD
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAtm extends VSPaymentGateway implements VSGatewayInterface {
    public function finalize(VSOrderPublicController $controller) {
        $orderCode = $controller->request->vs(3);
        $order = $this->checkOrder($controller, $orderCode);
        
        $data = array(
            'payment_type' => VSPaymentType::ATM,
            'status' => VSOrderStatus::PENDING_ATM
        );

        $controller->model->edit($order->getId(),$data);
        $order->setPaymentType(VSPaymentType::ATM);
        $order->setStatus(VSOrderStatus::PENDING_ATM);

        return $order;
    }

    public function process(VSOrderPublicController $controller) {
        // Get order id from url
        $orderId = intval($controller->request->vs(2));
        // Get last checking out
        $order = $controller->model->getLastCheckingOut($orderId);
        VSRedirect::to("order/paymentreturn/atm/".$order->getCode());
    }
    public function ipnProcess(VSOrderPublicController $controller){
    }
}
