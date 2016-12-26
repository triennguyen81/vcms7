<?php
/**
 * Class VSCartPublicController
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelProduct = VSModel::getInstance()->load('Product');
        // $this->modelOrder = VSModel::getInstance()->load("Order");
        // $this->modelOrderItem = VSModel::getInstance()->load($this->modelOrder,"Item");

        // $this->__combineFromOrder();
    }

    /**
     * Combine products from unfinished order.
     */
    private function __combineFromOrder() {
        try {
            $order = $this->modelOrder->getLastCheckingOut();
            $items = $this->modelOrderItem->getByOrderId($order->getId());

            foreach($items as $item) {
                $this->model->add($item->product(),$item->getQuantity());
            }

            $this->modelOrder->remove($order->getId());
        }
        catch(VSException $e) {
            // Do nothing if no checking out order
        }
    }

    public function index()
    {
        $cart            = $this->model->get();
        $products     = $this->modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);
        $cart->calculateTotal();

        if (VSModule::checkInstall('Attribute')) {
            $attributeModel = VSModel::getInstance()->load('Attribute');
            $attributeModel->loadForObjects($products);
        }

        $this->view->make(array(
            'cart'            => $cart
        ));
    }

    public function postAdd() {
        ddd($this->request->post());
    }

    public function add()
    {
        $productId = intval($this->request->vs(2));
        $isAjax = empty($this->request->get('ajax'))?false:true;

        if($isAjax) $result    = array('status' => true, 'message' => '');

        try {
            $product = $this->modelProduct->getItem($productId);

            $quantity = $this->request->vs(3)?intval($this->request->vs(3)):1;
            // Add to cart
            $cartItem = $this->model->add($product,$quantity);

            $successMsg = $this->lang->t('cart_add_product_success', 'Thêm sản phẩm vào giỏ hàng thành công.');

            // If request is not ajax calling, make redirection
            if (!$isAjax) {
                $this->setMessage($successMsg);
                // If return parameter is not passed
                if(empty($this->request->get('return'))) VSRedirect::to($this->request->vs(0));

                VSRedirect::to(VSRequest::referrer());
            }

            $cart = $this->model->get();
            // If request is ajax calling
            $result['message'] = $successMsg;
            $result['quantity']   = $cart->quantity();
            $result['totalitems'] = $cart->totalItems();
            VSJson::response($result);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $errorMsg = $this->lang->t('cart_add_product_fail', 'Thêm sản phẩm vào giỏ hàng thất bại.');
            if(!$isAjax) {
                $this->setErrors($errorMsg);
                // If return parameter is not passed
                if(empty($this->request->get('return'))) VSRedirect::to($this->request->vs(0));

                VSRedirect::to(VSRequest::referrer());
            }

            $result['status'] = false;
            $result['message'] = $errorMsg;
            VSJson::response($result);
        }
    }

    /**
     * Remove an item in cart.
     */
    public function remove()
    {
        $id = intval($this->request->vs(2));

        try {
            $this->model->remove($id);
            $cart = $this->model->get();

            // Clear all cart data if there is no item
            if(empty($cart->items())) $this->model->clear();
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->setErrors($this->lang->t('cart_remove_product_fail', 'Xóa sản phẩm khỏi giỏ hàng thất bại.'));
            VSRedirect::to($this->request->vs(0));
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function postUpdate()
    {
        $data = $this->request->post();
        $this->model->update($data['product_amount']);
        $this->setMessage($this->lang->t('cart_update_product_amount_success', "Cập nhập số lượng sản phẩm trong giỏ hàng thành công."));

        VSRedirect::to($this->request->vs(0));
    }
}
