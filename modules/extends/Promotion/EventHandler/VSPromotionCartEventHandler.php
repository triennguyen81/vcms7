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
        VSEvent::listen('cart/postAddItem', 'VSPromotionCartEventHandler::cartPostAddItem');
        VSEvent::listen('cart/subTotalChange', 'VSPromotionCartEventHandler::cartSubTotalChange');
        VSEvent::listen('cart/remove', 'VSPromotionCartEventHandler::removeCartCouponCode');
    }

    public static function __validateCartSubTotal() {
        // First getting if coupon code promotion input
        $modelPromotion   = VSModel::load('Promotion');
        $promotionHandler = VSPromotionHandler::getInstance();
        $promotions        = $promotionHandler->getInputCouponCodes();

        // No input coupon code promotion, nothing need to do
        if (empty($promotions)) {
            return;
        }

        // Getting cart to calculate sub-total
        $modelCart = VSModel::load('Cart');
        $cart      = $modelCart->get();

        $modelProduct = VSModel::load('Product');
        $products     = $modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);
        $cart->calculateTotal();
        // Checking if minimum cart sub-total meet the promotion criteria
        $removedMessages = [];
        $currencyText = self::$lang->t('global_currency', 'VNĐ');
        foreach($promotions as $promotion) {
            $minValueText = VSNumber::format($promotion->getMinValue()) . ' ' . $currencyText;
            if ($promotion->getMinValue() > $cart->total()) {
                $couponCode = $promotion->typeEntity();
                $promotionHandler->removeInputCouponCodeByPromotion($promotion);
                $removedMessages[] = VSString::format(
                    self::$lang->t('cart_coupon_code_removed', 'Mã khuyến mãi <b>%s</b> đã bị gỡ bỏ do không đủ điều kiện áp dụng với giá trị đơn hàng. Giá trị tối thiểu để áp dụng là <b>%s</b>.'),
                    $couponCode->getCode(), $minValueText
                );
            }
        }

        if(!empty($removedMessages)) {
            VSAlert::setError($removedMessages);
        }
    }

    /**
     * Process for cart sub-total changed.
     * When cart sub-total change, there are some condition need to re-validate.
     * E.g Minimum value of cart sub-total to apply Promotion.
     */
    public static function cartSubTotalChange() {
        self::__validateCartSubTotal();
    }

    /**
     * Check if there is coupon code posted, then apply coupon code promotion
     */
    public static function cartPostAddItem()
    {
        $code = VSString::trim(VSRequest::post('coupon_code'));
        if (empty($code)) {
            return;
        }

        $modelPromotion = VSModel::load('Promotion');
        $couponCode = VSPromotionHandler::getInstance()->applyCouponCode($code);

        VSAlert::setSuccess(VSString::format(
            self::$lang->t('promotion_use_coupon_code', 'Bạn đã sử dụng mã <b>%s</b> cho giỏ hàng'),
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
                self::$lang->t('cart_coupon_code_removed', 'Mã khuyến mãi <b>%s</b> đã bị gỡ bỏ do không đủ điều kiện áp dụng với giá trị đơn hàng. Giá trị tối thiểu để áp dụng là <b>%s</b>.'),
                $couponCode->getCode(), $minValueText
            );

            VSAlert::setErrors($message);
        }
    }
}
