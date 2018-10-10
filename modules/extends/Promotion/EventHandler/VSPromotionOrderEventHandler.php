<?php
/**
 * Class VSPromotionOrderEventHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionOrderEventHandler extends VSEventHandler implements VSEventHandlerInterface
{
    public function init()
    {
        VSEvent::listen('order/paymentreturn', 'VSPromotionOrderEventHandler::finalize');
    }

    public static function finalize(VSOrderEntity $order, VSUserEntity $user = null)
    {
        $modelPromotion = VSModel::load('Promotion');
        // $modelPromotion->getActiveByProducts($cartProducts, VSDateTime::create()->toDateTimeString());
        // $modelProduct = VSModel::load('Product');
        // $cartProducts = $modelProduct->getByIds($cart->productIds());
        // Log used coupon code
        // $modelCouponCode = VSModel::load($modelPromotion, 'CouponCode/');
        // $modelCouponCode->log($user, $order);
        // Cleaning applied promotion
        $promotionHandler  = VSPromotionHandler::getInstance();
        $savedPromotionIds = $promotionHandler->getSavedPromotionIds();
        // ddd($savedPromotionIds);
        if (!empty($savedPromotionIds)) {
            $data = [
                'order_id'    => $order->getId(),
                'order_total' => $order->getTotal() - $order->getShippingFee(),
            ];

            if (null !== $user) {
                $data['user_id'] = $user->getId();
            }

            $modelPromotionLog = VSModel::load($modelPromotion, 'PromotionLog');
            foreach ($savedPromotionIds as $promotionId => $valid) {
                $data['promotion_id'] = $promotionId;
                $modelPromotionLog->add($data);
            }
        }

        // Cleaning all applied promotion
        $promotionHandler->clear();
    }
}
