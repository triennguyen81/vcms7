<?php
/**
 * Class VSCartPublicController
 */

class VSCartPublicController extends VSControllerPublic
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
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

        $this->modelProduct = VSModel::getInstance()->load('Product');

        if (!VSSession::get('cart')) {
            VSSession::set('cart', array());
        }
    }

    public function index()
    {
        $cart            = VSSession::get('cart');
        $listProduct     = $this->modelProduct->getByIds(array_keys($cart));
        $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
        $cartTotalPrice  = 0;

        foreach ($cart as $productId => $productAmount) {
            $cartTotalPrice += ($listProduct[$productId]->getPrice() * $productAmount);
        }

        $this->view->make(array(
            'cart'            => $cart,
            'cartTotalPrice'  => $cartTotalPrice,
            'listProduct'     => $listProduct,
            'listProductImgs' => $listProductImgs,
        ));
    }

    public function add()
    {
        $productId = intval(VSRequest::vs(2));

        try {
            $product = $this->modelProduct->getItem($productId);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->setErrors($this->lang->t('cart_add_product_fail', 'Thêm sản phẩm vào giỏ hàng thất bại.'));
            VSRedirect::to(VSRequest::referrer());
        }

        $amount = VSRequest::vs(3) ? intval(VSRequest::vs(3)) : 1;
        $cart   = VSSession::get('cart');

        if (array_key_exists($productId, $cart)) {
            $cart[$productId] += $amount;
        } else {
            $cart[$productId] = $amount;
        }

        VSSession::set('cart', $cart);

        if ($amount == 1) {
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->setMessage($this->lang->t('cart_add_product_success', 'Thêm sản phẩm vào giỏ hàng thành công.'));
        VSRedirect::to(VSRequest::referrer());
    }

    public function remove()
    {
        $productId = intval(VSRequest::vs(2));

        try {
            $product = $this->modelProduct->getItem($productId);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->setErrors($this->lang->t('cart_remove_product_fail', 'Xóa sản phẩm khỏi giỏ hàng thất bại.'));
            VSRedirect::to(VSRequest::vs(0));
        }

        $cart = VSSession::get('cart');

        if (array_key_exists($productId, $cart)) {
            unset($cart[$productId]);
        }

        VSSession::set('cart', $cart);

        if (!empty($cart)) {
            $this->setMessage($this->lang->t('cart_remove_product_success', 'Xóa sản phẩm khỏi giỏ hàng thành công.'));
        }

        VSRedirect::to(VSRequest::referrer());
    }
}
