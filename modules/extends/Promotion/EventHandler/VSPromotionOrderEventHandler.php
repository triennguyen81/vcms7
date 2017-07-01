<?php
/**
 * Class VSPromotionOrderEventHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionOrderEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function init() {
        VSEvent::listen('order/paymentreturn',"VSPromotionOrderEventHandler::finalize");
    }

    public static function finalize(VSUserEntity $user, VSOrderEntity $order) {
        $modelPromotion           = VSModel::getInstance()->load("Promotion");
        // $modelPromotion->getActiveByProducts($cartProducts, VSDatetime::create()->toDateTimeString());
        // $modelProduct = VSModel::getInstance()->load("Product");
        // $cartProducts = $modelProduct->getByIds($cart->productIds());
        // Log used coupon code
        $modelCouponCode = VSModel::getInstance()->load($modelPromotion,"CouponCode/");
        $modelCouponCode->log($user, $order);
        // Cleaning applied promotion
        $promotionHandler = VSPromotionHandler::getInstance();
        $savedPromotionIds = $promotionHandler->getSavedPromotionIds();
        if(!empty($savedPromotionIds)) {
            $savedPromotionIds = VSArray::unique($savedPromotionIds);
            $data = array(
                'user_id' => $user->getId(),
                'order_id' => $order->getId(),
                'order_total' => $order->getTotal()-$order->getShippingFee()
            );

            $modelPromotionLog = VSModel::getInstance()->load($modelPromotion,"PromotionLog");
            foreach($savedPromotionIds as $promotionId => $valid) {
                $data['promotion_id'] = $promotionId;
                $modelPromotionLog->add($data);
            }
        }

        // Cleaning all applied promotion
        $promotionHandler->clear();
    }
}
