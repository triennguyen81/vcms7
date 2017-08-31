<?php
/**
 * Class VSCartPublicController
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.1, Cart 1.0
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
            ddd($link, $this->request->vs(1));
            $this->view->addNav($this->lang->t($this->request->vs(0) . '_nav', ucfirst($this->request->vs(0))), $link);
        }
    }

    public function index()
    {
        $cart     = $this->model->get();
        $products = $this->modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);
        //get ProductImg show in page cart
        $productImgs = VSFile::getInstance()->getRepresentative('Product', VSArray::keys($products));
        //add max value for quantity can edit in admin mode, default 20
        $maxQuantity = VSSetting::s('cart_quantity_product_limit', 20);
        $vars        = array(
            'cart'        => $cart,
            'productImgs' => $productImgs,
            'maxQuantity' => $maxQuantity,
        );
        //check empty cart
        if (empty($cart->items())) {
            $this->setMessage($this->lang->t('cart_empty_message', "Giỏ hàng của bạn hiện tại đang rỗng, vui lòng mua hàng trước khi quay lại trang này"));
            VSRedirect::to($this->request->vs(2));

        }

        try {
            $user = null;
            // Cart recommended bought product
            $productLimit   = VSSetting::s('cart_recommended_bought_product_limit', 8);
            $boughtProducts = array();
            if (VSModule::checkInstall("User")) {
                $modelUser = VSModel::getInstance()->load("User");
                $user      = $modelUser->getLoggedIn();
                // Process with logged in user
                if (false !== $user) {
                    // Loading coin
                    if (VSModule::checkInstall("Coin")) {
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
                    if (VSSetting::s('cart_recommended_bought_product', 0) == 1) {
                        $modelOrder     = VSModel::getInstance()->load("Order");
                        $productIds     = $modelOrder->getUserBoughtProductIds($user);
                        $boughtProducts = $this->modelProduct->getByIds($productIds, array('limit' => $productLimit));
                    }
                }
            }

            if (VSSetting::s('cart_recommended_bought_product', 0) == 1) {
                $productQuantity = count($boughtProducts);
                if ($productQuantity < $productLimit) {
                    // Get more products to let quantity same as limit
                    $filters = array(
                        'limit'      => $productLimit - $productQuantity,
                        'visibility' => array(VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH),
                        // 'sort'       => array('bought' => 'DESC'),
                        'virtual'    => array('Product'),
                    );

                    $boughtProducts += $this->modelProduct->getAll($filters);
                }

                $vars['boughtProducts'] = $boughtProducts;
            }

            // Load promotion for products
            if (VSModule::checkInstall("Promotion")) {
                $modelPromotion = VSModel::getInstance()->load("Promotion");
                $modelPromotion->getActiveByProducts($products, VSDateTime::create()->toDateTimeString());
                $vars['promotionHandler'] = VSPromotionHandler::getInstance();
            }

            $allProducts = $boughtProducts + $products;
            // Load user group price
            if ($user instanceof VSUserEntity && !empty($allProducts)) {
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

    private function __addItem($data = array())
    {
        $productId = intval($data['product_id']);
        $quantity  = empty($data['quantity']) ? 1 : $data['quantity'];
        $isAjax    = $data['is_ajax'];

        // Check if current request is from ajax
        if ($isAjax) {
            $result = array('status' => true, 'message' => '');
        }

        try {
            $product = $this->modelProduct->getItem($productId);
            // For configurable or bundle
            $productItems = array();
            // Configurable product process
            if ($product->getType() == VSProductType::CONFIGURABLE) {
                $configurableId = $data['configurable_id'];
                // If configurable id is empty
                if (empty($configurableId)) {
                    // Ajax pop up to choose configurable attribute
                    if ($isAjax) {
                        $result['config'] = true;
                        $result['html']   = $this->view->render('Cart/configure', array(
                            'product' => $product,
                        ), false);

                        VSJson::response($result);
                    } else {
                        // Throw exception
                        throw new VSException("Bạn chưa chọn chi tiết sản phẩm cần mua", 'cart_configuration_empty');
                    }
                }

                $configurableProduct                         = $this->modelProduct->getItem($configurableId);
                $productItems[$configurableProduct->getId()] = $configurableProduct;
            }

            $cart         = $this->model->get();
            $item         = $cart->item($product->getId());
            $itemQuantity = 0;
            if ($item instanceof VSCartItemEntity) {
                $itemQuantity = $item->quantity();
            }

            if (($itemQuantity + $quantity) > VSSetting::s('cart_quantity_product_limit', 20)) {
                $this->setErrors($this->lang->t(
                    'cart_add_quantity_over_limit',
                    "Bạn đã mua quá số lượng cho phép của mỗi sản phẩm trong một đơn hàng. Số lượng được điều chỉnh thành số lượng tối đa cho phép."
                ));
                VSRedirect::to($this->request->vs(0));

            }

            // Add to cart
            $cartItem   = $this->model->add($product, $quantity, $productItems);
            $successMsg = $this->lang->t('cart_add_product_success', 'Thêm sản phẩm vào giỏ hàng thành công.');
            // Trigger post add to cart
            VSEvent::trigger("cart/postAdd");

            // If request is not ajax calling, make redirection
            if (!$isAjax) {
                $this->setMessage($successMsg);
                // If return parameter is not passed
                if (empty($data['return'])) {
                    VSRedirect::to($this->request->vs(0));
                }

                VSRedirect::to(VSRequest::referrer());
            }

            // If request is ajax calling
            $result['message']    = $successMsg;
            $result['quantity']   = $cart->quantity();
            $result['totalitems'] = $cart->totalItems();
            VSJson::response($result);
        } catch (VSUnauthenticatedUserException $e) {
            $errorMsg = $e->message();
        } catch (VSInvalidCouponCodeException $e) {
            $errorMsg = $e->message();
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $errorMsg = $e->message();
            if ($isAjax) {
                $result['status']  = false;
                $result['message'] = $errorMsg;
                VSJson::response($result);
            }
        }

        $this->setErrors($errorMsg);
        // If return parameter is not passed
        if (empty($data['return'])) {
            VSRedirect::to($this->request->vs(0));
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function add()
    {
        $this->__addItem(array(
            'product_id'      => $this->request->vs(2),
            'configurable_id' => $this->request->get('configurable_id'),
            'quantity'        => $this->request->vs(3),
            'is_ajax'         => empty($this->request->get('ajax')) ? false : true,
            'return'          => $this->request->get('return'),
        ));
    }

    public function postAdd()
    {
        $this->__addItem(array(
            'product_id'      => $this->request->post('product_id'),
            'configurable_id' => $this->request->post('configurable_id'),
            'quantity'        => $this->request->post('quantity'),
            'is_ajax'         => empty($this->request->post('ajax')) ? false : true,
            'return'          => $this->request->post('return'),
        ));
    }

    /**
     * Remove all item in cart by one click
     * Add by phu.lv@vietsol.net
     * Date: Fri 1:07 04/08/2017
     */
    public function clear()
    {
        // One click clear all cart
        $this->model->clear();
        // Set alert message
        $this->setMessage($this->lang->t('cart_clearAll_success', "Đã xóa toàn bộ sản phẩm trong giỏ hàng thành công."));
        // Redirect to parrent page
        VSRedirect::to($this->request->vs(0));

    }
    /**
     * Remove an item in cart
     */
    public function remove()
    {
        $id     = intval($this->request->vs(2));
        $subId  = intval($this->request->vs(3));
        $errors = array();

        try {
            $this->model->remove($id, $subId);
            $cart = $this->model->get();

            // Clear applied coupon code if cart total is not valid.
            VSEvent::trigger('cart/remove');

            // Clear all cart data if there is no item
            if (empty($cart->items())) {
                $this->model->clear();
            }

            if (!empty($errors)) {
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
