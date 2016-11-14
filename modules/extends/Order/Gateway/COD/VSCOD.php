<?php
/**
 * Class VSCOD
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCOD implements VSGatewayInterface {
    public function process(VSControllerPublic $controller) {
        $order = $controller->model->getLastCheckingOut($controller->request->vs(2));
        $data = array(
            'orders_payment_type' => VSPaymentType::COD,
            'orders_status' => VSOrderStatus::PENDING_COD
        );

        $controller->model->edit($order->getId(),$data);
        return $order;
    }
}
