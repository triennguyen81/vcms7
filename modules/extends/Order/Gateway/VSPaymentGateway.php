<?php
/**
 * Class VSPaymentGateway
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPaymentGateway
{
    public function checkOrder(VSOrderPublicController $controller, $orderCode = "")
    {
        $order = $controller->model->getByCode($orderCode);
        if ($order->getStatus() != VSOrderStatus::CHECKING_OUT) {
            throw new VSException(
                "Đơn hàng mà bạn cần truy xuất đã được xử lý",
                'order_not_checking_out'
            );
        }

        if ($controller->request->vs(2) != 'ipn') {
            $user = $controller->checkLogin();

            if ($user !== false && $order->getUserId() != $user->getId()) {
                throw new VSException(
                    "Tài khoản của bạn không khớp với thông tin đơn hàng cần truy xuất",
                    'order_user_not_match'
                );
            }
        }

        return $order;
    }
}
