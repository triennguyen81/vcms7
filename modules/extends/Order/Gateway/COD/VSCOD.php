<?php
/**
 * Class VSCOD
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCod extends VSPaymentGateway implements VSGatewayInterface {
    public function finalize(VSOrderPublicController $controller) {
        $orderId = $controller->request->vs(3);
        $order = $this->checkOrder($controller,$orderId);

        $data = array(
            'orders_payment_type' => VSPaymentType::COD,
            'orders_status' => VSOrderStatus::PENDING_COD
        );

        $controller->model->edit($order->getId(),$data);
        $order->setPaymentType(VSPaymentType::COD);
        $order->setStatus(VSOrderStatus::PENDING_COD);
        
        return $order;
    }

    public function process(VSOrderPublicController $controller) {
        $order = $controller->model->getLastCheckingOut($controller->request->vs(2));
        VSRedirect::to("order/paymentreturn/cod/".$order->getId());
    }
}
