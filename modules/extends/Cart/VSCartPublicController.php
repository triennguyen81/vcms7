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
        $this->model        = VSModel::getInstance()->load($this);
        $this->modelProduct = VSModel::getInstance()->load('Product');

        // Module breadcrumb
        if (!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0) . '_show_module_breadcrumb', 1)) {
            $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . "_nav", ucfirst($this->request->vs(0))), $link);
        }
    }

    public function index()
    {
        $cart     = $this->model->get();
        $products = $this->modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);

        $vars = array(
            'cart' => $cart,
        );

        try {
            $user = null;
            // Cart recommended bought product
            $productLimit = VSSetting::s('cart_recommended_bought_product_limit',8);
            $boughtProducts = array();
            if (VSModule::checkInstall("User")) {
                $modelUser = VSModel::getInstance()->load("User");
                $user      = $modelUser->getLoggedIn();
                // Process with logged in user
                if (false !== $user) {
                    // Loading coin
                    if(VSModule::checkInstall("Coin")) {
                        // Get coin account
                        $modelCoin           = VSModel::getInstance()->load("Coin");
                        $coinAccount         = $modelCoin->getByUser($user);
                        $vars['coinAccount'] = $coinAccount;

                        // Get coin using of user
                        $modelCoinUsing    = VSModel::getInstance()->load($modelCoin, "CoinUsing");
                        $coinUsing         = $modelCoinUsing->getByUserId($user->getId());
                        $vars['coinUsing'] = $coinUsing;
                    }
                    // Get cart recommended bought products
                    if(VSSetting::s('cart_recommended_bought_product',0) == 1) {
                        $modelOrder = VSModel::getInstance()->load("Order");
                        $productIds = $modelOrder->getUserBoughtProductIds($user);
                        $boughtProducts = $this->modelProduct->getByIds($productIds,array('limit' => $productLimit));
                    }
                }
            }

            if(VSSetting::s('cart_recommended_bought_product',0) == 1) {
                $productQuantity = count($boughtProducts);
                if($productQuantity < $productLimit) {
                    // Get more products to let quantity same as limit
                    $filters = array(
                        'limit' => $productLimit-$productQuantity,
                        'visibility' => array(VSProductVisibility::CATALOG,VSProductVisibility::CATALOG_SEARCH),
                        'sort' => array('bought' => 'DESC'),
                         'virtual' => array('Product')
                    );

                    $boughtProducts += $this->modelProduct->getAll($filters);
                }

                $vars['boughtProducts'] = $boughtProducts;
            }

            $allProducts = $boughtProducts+$products;
            // Load user group price
            if($user instanceof VSUserEntity && !empty($allProducts)) {
                $modelUserGroupPrice = VSModel::getInstance()->load($this->modelProduct, "UserGroupPrice");
                $modelUserGroupPrice->loadForProducts($allProducts);
            }

            // Load product attributes
            if (!empty($allProducts) && VSModule::checkInstall('Attribute')) {
                $attributeModel = VSModel::getInstance()->load('Attribute');
                $attributeModel->loadForObjects($allProducts);
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        // Calculate cart total
        $cart->calculateTotal();
        $this->view->make($vars);
    }

    public function postAdd()
    {
        $productId = $this->request->post('product_id');
        // Check if current request is from ajax
        $isAjax = empty($this->request->post('ajax'))?false:true;
        if ($isAjax) {
            $result = array('status' => true, 'message' => '');
        }

        try {
            $product = $this->modelProduct->getItem($productId);
            // For configurable or bundle
            $productItems = array();
            // Configurable product process
            if ($product->getType() == VSProductType::CONFIGURABLE) {
                $configurableId = $this->request->post('configurable_id');
                // If configurable id is empty
                if(empty($configurableId)) {
                    // Ajax pop up to choose configurable attribute
                    if($isAjax) {
                        $result['config'] = true;
                        $result['html'] = $this->view->render('Cart/configure',array(
                            'product' => $product
                        ), false);

                        VSJson::response($result);
                    }
                    else {
                        // Throw exception
                        throw new VSException("Bạn chưa chọn chi tiết sản phẩm cần mua",'cart_configuration_empty');
                    }
                }

                $configurableProduct = $this->modelProduct->getItem($configurableId);
                $productItems[$configurableProduct->getId()] = $configurableProduct;
            }

            $quantity = intval($this->request->post('quantity'));
            $quantity = empty($quantity) ? 1 : $quantity;

            // Add to cart
            $cartItem = $this->model->add($product, $quantity, $productItems);

            $successMsg = $this->lang->t('cart_add_product_success', 'Thêm sản phẩm vào giỏ hàng thành công.');

            // If request is not ajax calling, make redirection
            if (!$isAjax) {
                $this->setMessage($successMsg);
                // If return parameter is not passed
                if (empty($this->request->get('return'))) {
                    VSRedirect::to($this->request->vs(0));
                }

                VSRedirect::to(VSRequest::referrer());
            }

            $cart = $this->model->get();
            // If request is ajax calling
            $result['message']    = $successMsg;
            $result['quantity']   = $cart->quantity();
            $result['totalitems'] = $cart->totalItems();
            VSJson::response($result);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $errorMsg = $e->message();
            if (!$isAjax) {
                $this->setErrors($errorMsg);
                // If return parameter is not passed
                if (empty($this->request->get('return'))) {
                    VSRedirect::to($this->request->vs(0));
                }

                VSRedirect::to(VSRequest::referrer());
            }

            $result['status']  = false;
            $result['message'] = $errorMsg;
            VSJson::response($result);
        }
    }

    // public function add()
    // {
    //     $productId = intval($this->request->vs(2));
    //     // Check if current request is from ajax
    //     $isAjax = empty($this->request->get('ajax')) ? false : true;
    //     if ($isAjax) {
    //         $result = array('status' => true, 'message' => '');
    //     }
    //
    //     try {
    //         $product = $this->modelProduct->getItem($productId);
    //
    //         $quantity = $this->request->vs(3) ? intval($this->request->vs(3)) : 1;
    //         // Add to cart
    //         $cartItem = $this->model->add($product, $quantity);
    //
    //         $successMsg = $this->lang->t('cart_add_product_success', 'Thêm sản phẩm vào giỏ hàng thành công.');
    //
    //         // If request is not ajax calling, make redirection
    //         if (!$isAjax) {
    //             $this->setMessage($successMsg);
    //             // If return parameter is not passed
    //             if (empty($this->request->get('return'))) {
    //                 VSRedirect::to($this->request->vs(0));
    //             }
    //
    //             VSRedirect::to(VSRequest::referrer());
    //         }
    //
    //         $cart = $this->model->get();
    //         // If request is ajax calling
    //         $result['message']    = $successMsg;
    //         $result['quantity']   = $cart->quantity();
    //         $result['totalitems'] = $cart->totalItems();
    //         VSJson::response($result);
    //     } catch (VSException $e) {
    //         VSDebug::logError($e->message());
    //
    //         $errorMsg = $this->lang->t('cart_add_product_fail', 'Thêm sản phẩm vào giỏ hàng thất bại.');
    //         if (!$isAjax) {
    //             $this->setErrors($errorMsg);
    //             // If return parameter is not passed
    //             if (empty($this->request->get('return'))) {
    //                 VSRedirect::to($this->request->vs(0));
    //             }
    //
    //             VSRedirect::to(VSRequest::referrer());
    //         }
    //
    //         $result['status']  = false;
    //         $result['message'] = $errorMsg;
    //         VSJson::response($result);
    //     }
    // }

    /**
     * Remove an item in cart.
     */
    public function remove()
    {
        $id = intval($this->request->vs(2));
        $subId = intval($this->request->vs(3));
        $errors = array();

        try {
            $this->model->remove($id, $subId);
            $cart = $this->model->get();

            // Clear applied coupon code if cart total is not valid.
            if(VSModule::checkInstall("Promotion")) {
                $couponCodes = $cart->couponCodes();
                if(!empty($couponCodes)) {
                    $products = $this->modelProduct->getByIds($cart->productIds());
                    $cart->addProducts($products);
                    $cart->calculateTotal();

                    $modelPromotion = VSModel::getInstance()->load("Promotion");
                    foreach($couponCodes as $couponCode) {
                        $promotion = $modelPromotion->getItem($couponCode->getPromotionId());
                        $minValueText = number_format($promotion->getMinValue())." ".$this->lang->t('global_currency',"VNĐ");
                        if($promotion->getMinValue() > $cart->total()) {
                            $cart->removeCouponCode($couponCode);
                            $errors[] = sprintf(
                                $this->lang->t('cart_coupon_code_removed',"Mã khuyến mãi %s đã bị gỡ bỏ do không đủ điều kiện áp dụng với giá trị đơn hàng. Giá trị tối thiểu để áp dụng là %s."),
                                $couponCode->getCode(), $minValueText
                            );
                        }
                    }
                }
            }

            // Clear all cart data if there is no item
            if (empty($cart->items())) {
                $this->model->clear();
            }
            if(!empty($errors)) {
                $this->setErrors($errors);
                $this->model->save();
            }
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
