<?php
/**
 * Class VSShippingPublicController
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Shipping 1.0
 */

class VSShippingPublicController extends VSControllerPublic
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::load($this);
    }

    public function calculate()
    {
        VSJson::process(function () {
            // Initialize the cart data
            $modelCart   = VSModel::load('Cart');
            $cart        = $modelCart->get();

            // Load products to cart
            $modelProduct = VSModel::load('Product');
            $products = $modelProduct->getByIds($cart->productIds());

            // Check if promotion module is installed and load neccessary data
            $promotionHandler = null;
            if(VSModule::checkInstall('Promotion')) {
                $promotionHandler = VSPromotionHandler::getInstance()->loadActivePublicCouponCodes()->loadCouponCodes();
                $promotionHandler->mapProducts($products);
            }

            $cart->addProducts($products);
            $cart->calculateTotal();

            // Getting post data to calculate
            $data = VSArray::remove('vs', $this->request->get());
            // This method currently don't use API or interface, need to check API to rewrite later
            // For sapakitchen currently
            $shippingFee = $this->model->calculate($data);
            $total       = number_format($cart->finalTotal());

            $text      = $this->lang->t('shipping_free', 'Miễn phí');
            $totalText = number_format($cart->finalTotal()) . ' ' . $this->lang->t('global_currency', 'đ');
            if ($shippingFee < 0) {
                $text = $this->lang->t('shipping_unidentify', 'Chưa xác định');
            } elseif ($shippingFee > 0) {
                $text      = number_format($shippingFee) . ' ' . $this->lang->t('global_currency', 'đ');
            }

            $result = [
                'ship'  => ['number' => $shippingFee, 'text' => $text],
                'total' => ['number' => $total, 'text' => $totalText],
            ];

            return $result;
        });
    }

    public function postCalculate()
    {
        VSJson::process(function () {
            // Initialize the cart data
            $modelCart   = VSModel::load('Cart');
            $cart        = $modelCart->get();

            // Load products to cart
            $modelProduct = VSModel::load('Product');
            $products = $modelProduct->getByIds($cart->productIds());

            // Check if promotion module is installed and load neccessary data
            $promotionHandler = null;
            if(VSModule::checkInstall('Promotion')) {
                $promotionHandler = VSPromotionHandler::getInstance()->loadActivePublicCouponCodes()->loadCouponCodes();
                $promotionHandler->mapProducts($products);
            }

            $cart->addProducts($products);
            $cart->calculateTotal();

            // Getting post data to calculate
            $data = $this->request->post();
            // This method currently don't use API or interface, need to check API to rewrite later
            // For sapakitchen currently
            $shippingFee = $this->model->calculate($data);
            $total       = number_format($cart->finalTotal());

            $text      = $this->lang->t('shipping_free', 'Miễn phí');
            $totalText = number_format($cart->finalTotal()) . ' ' . $this->lang->t('global_currency', 'đ');
            if ($shippingFee < 0) {
                $text = $this->lang->t('shipping_unidentify', 'Chưa xác định');
            } elseif ($shippingFee > 0) {
                $text      = number_format($shippingFee) . ' ' . $this->lang->t('global_currency', 'đ');
            }

            $result = [
                'ship'  => ['number' => $shippingFee, 'text' => $text],
                'total' => ['number' => $total, 'text' => $totalText],
            ];

            return $result;
        });
    }
}
