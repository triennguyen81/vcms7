<?php
/**
 * Class VSPromotionCartEventHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionCartEventHandler extends VSEventHandler implements VSEventHandlerInterface
{
    public function __construct()
    {
        parent::__construct();
    }

    public function init()
    {
        VSEvent::listen('cart/remove', 'VSPromotionCartEventHandler::removeCartCouponCode');
        VSEvent::listen('cart/postAdd', 'VSPromotionCartEventHandler::postAddCart');
    }

    /**
     * A trigger called when posting data to add to cart.
     */
    public static function postAddCart()
    {
        $code = VSString::trim(VSRequest::post('coupon_code'));
        if (empty($code)) {
            return;
        }

        $modelPromotion = VSModel::load('Promotion');
        $couponCode = VSPromotionHandler::getInstance()->applyCouponCode($code);

        VSAlert::setSuccess(VSString::format(
            self::$lang->t('promotion_use_coupon_code',"Bạn đã sử dụng mã <b>%s</b> cho giỏ hàng"),
            $couponCode->getCode())
        );
    }

    /**
     * A trigger to remove invalid coupon code when cart remove item.
     */
    public static function removeCartCouponCode()
    {
        $modelCart = VSModel::load('Cart');
        $cart      = $modelCart->get();

        $modelPromotion   = VSModel::load('Promotion');
        $promotionHandler = VSPromotionHandler::getInstance();
        $promotion        = $promotionHandler->getInputCouponCode();

        if (false === $promotion) {
            return;
        }

        $modelProduct = VSModel::load('Product');
        $products     = $modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);
        $cart->calculateTotal();

        $minValueText = VSNumber::format($promotion->getMinValue()) . ' ' . self::$lang->t('global_currency', 'VNĐ');
        if ($promotion->getMinValue() > $cart->total()) {
            $couponCode = $promotion->typeEntity();
            $promotionHandler->removeInputCouponCode();
            $message = sprintf(
                self::$lang->t('cart_coupon_code_removed', 'Mã khuyến mãi %s đã bị gỡ bỏ do không đủ điều kiện áp dụng với giá trị đơn hàng. Giá trị tối thiểu để áp dụng là %s.'),
                $couponCode->getCode(), $minValueText
            );

            VSAlert::setErrors($message);
        }
    }
}
