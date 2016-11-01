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
    }

    public function index()
    {
        $cart            = $this->model->get();
        $products     = $this->modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);

        if (VSModule::checkInstall('Attribute')) {
            $attributeModel = VSModel::getInstance()->load('Attribute');
            $attributeModel->loadForObjects($products);
        }

        $productImgs = VSFile::getInstance()->getRepresentative('Product', VSArray::keys($products));
        // $cartTotalPrice  = 0;

        // foreach ($cart as $productId => $productAmount) {
        //     $cartTotalPrice += ($listProduct[$productId]->getSalesPrice() * $productAmount);
        // }

        $this->view->make(array(
            'cart'            => $cart,
            // 'cartTotalPrice'  => $cartTotalPrice,
            // 'products'     => $products,
            'productImgs' => $productImgs,
        ));
    }

    public function add()
    {
        $productId = intval(VSRequest::vs(2));
        $result    = array('error_msg' => '', 'success_msg' => '');

        try {
            $product = $this->modelProduct->getItem($productId);

            $quantity = VSRequest::vs(3)?intval(VSRequest::vs(3)):1;
            $cart = $this->model->add($product,$quantity);

            if (!VSRequest::vs(3) && !VSRequest::get('ajax')) {
                VSRedirect::to(VSRequest::vs(0));
            }

            $successMsg = $this->lang->t('cart_add_product_success', 'Thêm sản phẩm vào giỏ hàng thành công.');

            if (VSRequest::get('ajax')) {
                $result['success_msg'] = $successMsg;
                $result['count']       = count($cart);
                VSJson::response($result);
            } else {
                $this->setMessage($successMsg);
                VSRedirect::to(VSRequest::referrer());
            }
        } catch (VSException $e) {
            $errorMsg = $this->lang->t('cart_add_product_fail', 'Thêm sản phẩm vào giỏ hàng thất bại.');

            if (VSRequest::get('ajax')) {
                $result['error_msg'] = $errorMsg;
                VSJson::response($result);
                return;
            }

            $this->setErrors($errorMsg);
            VSRedirect::to(VSRequest::referrer());
        }
    }

    public function addAjax()
    {
        $productId = intval(VSRequest::vs(2));
        $result    = array('error_msg' => '', 'success_msg' => '');

        try {
            $product = $this->modelProduct->getItem($productId);

            $quantity = VSRequest::vs(3)?intval(VSRequest::vs(3)):1;
            $cart = $this->model->add($product,$quantity);
            $result['success_msg'] = $successMsg;
            $cartItem = $this->model->get();
            echo (count($cartItem->items()));
            // VSJson::response($result);
           
        } catch (VSException $e) {
            $result['error_msg'] = $errorMsg;
            VSJson::response($result);
            return;            
        }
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

        unset($_SESSION['vscart'][$productId]);
        // ddd($this->model->get());
        // $cart = VSCart::get();
        // if (array_key_exists($productId, $cart)) {
        //     unset($cart[$productId]);
        // }
        // VSCart::set($cart);
        // if (!empty($cart)) {
        //     $this->setMessage($this->lang->t('cart_remove_product_success', 'Xóa sản phẩm khỏi giỏ hàng thành công.'));
        // }

        VSRedirect::to(VSRequest::referrer());
    }

    public function postUpdate()
    {
        $postData = $this->request->post();
        
        if (isset($postData['btn-update-amount'])) {
            foreach ($_SESSION['vscart'] as $key => $value) {
                $_SESSION['vscart'][$key]=$postData['product_amount'][$key];
            }
            // $cart = VSCart::get();

            // foreach ($postData['amount_product_ids'] as $k => $productId) {
            //     if (isset($postData['product_amount'][$k]) && empty($postData['product_amount'][$k])) {
            //         $postData['product_amount'][$k] = 1;
            //     }

            //     if (array_key_exists($productId, $cart) && isset($postData['product_amount'][$k])) {
            //         $cart[$productId] = $postData['product_amount'][$k];
            //     }
            // }

            // VSCart::set($cart);

            $this->setMessage($this->lang->t('cart_update_product_amount_success', "Cập nhập số lượng sản phẩm trong giỏ hàng thành công."));
        }

        if (isset($postData['btn-remove']) && isset($postData['product_ids'])) {
            $cart = VSCart::get();

            foreach ($postData['product_ids'] as $productId) {
                if (array_key_exists($productId, $cart)) {
                    unset($cart[$productId]);
                }
            }

            if (!empty($cart)) {
                $this->setMessage($this->lang->t('cart_remove_product_success', 'Xóa sản phẩm khỏi giỏ hàng thành công.'));
            }

            VSCart::set($cart);
        }

        VSRedirect::to(VSRequest::vs(0));
    }
}
