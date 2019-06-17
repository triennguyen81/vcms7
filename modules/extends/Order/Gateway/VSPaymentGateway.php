<?php
/**
 * Class VSPaymentGateway
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

<<<<<<< HEAD
            if ($user !== false && $order->getUserId() != $user->getId()) {
=======
            if(null !== $user && $order->getUserId() != $user->getId()) {
>>>>>>> fdb60e6bfd766da092b9dc1788b2bb1040f1cb57
                throw new VSException(
                    "Tài khoản của bạn không khớp với thông tin đơn hàng cần truy xuất",
                    'order_user_not_match'
                );
            }
        }

        return $order;
    }
}
