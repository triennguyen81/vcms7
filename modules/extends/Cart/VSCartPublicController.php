<?php
/**
 * Class VSCartPublicController
 *
 * @category  Module
 * @package   Cart
 * @author    BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since     VCMS 7.1, Cart 1.0
 */
class VSCartPublicController extends VSControllerPublic
{
    private static $__instance = null;

    /**
     * getInstance
     *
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
        $this->model        = VSModel::load($this);
        $this->modelProduct = VSModel::load('Product');

        $this->view->setTitle($this->lang->t('cart_page_title', 'Giỏ hàng'));

        // Module breadcrumb
        if (VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }
    }

    public function index()
    {
        $cart     = $this->model->get();
        $products = $cart->loadProducts();
        //add max value for quantity can edit in admin mode, default 20
        $maxQuantity = VSSetting::s('cart_quantity_product_limit', 20);
        $vars        = [
            'cart'        => $cart,
            'maxQuantity' => $maxQuantity,
        ];

        // //check empty cart
        // if (empty($cart->items())) {
        //     VSAlert::setSuccess($this->lang->t('cart_empty_message', 'Giỏ hàng của bạn hiện tại đang rỗng, vui lòng mua hàng trước khi quay lại trang này'));
        //     VSRedirect::to($this->request->vs(2));
        // }

        try {
            $user = null;
            // Cart recommended bought product
            $productLimit   = VSSetting::s('cart_recommended_bought_product_limit', 8);
            $boughtProducts = [];
            if (VSModule::checkInstall('User')) {
                $modelUser = VSModel::load('User');
                $user      = VSUserLoginHandler::getLoggedIn();
                // Process with logged in user
                if (null !== $user) {
                    // Loading coin
                    if (VSModule::checkInstall('Coin')) {
                        // Get coin account
                        $modelCoin           = VSModel::load('Coin');
                        $coinAccount         = $modelCoin->getByUser($user);

                        if(null !== $coinAccount) {
                            $vars['coinAccount'] = $coinAccount;

                            // Get coin using of user
                            $modelCoinUsing    = VSModel::load($modelCoin, 'CoinUsing');
                            $coinUsing         = $modelCoinUsing->getByUserId($user->getId());
                            $vars['coinUsing'] = $coinUsing;
                        }
                    }
                    // Get cart recommended bought products
                    if (VSSetting::s('cart_recommended_bought_product', 0) == 1) {
                        $modelOrder     = VSModel::load('Order');
                        $productIds     = $modelOrder->getUserBoughtProductIds($user);
                        $boughtProducts = $this->modelProduct->getByIds($productIds, ['limit' => $productLimit]);
                    }
                }
            }

            if (VSSetting::s('cart_recommended_bought_product', 0) == 1) {
                $productQuantity = count($boughtProducts);
                if ($productQuantity < $productLimit) {
                    // Get more products to let quantity same as limit
                    $filters = array(
                        'limit'      => $productLimit - $productQuantity,
                        'visibility' => [VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH],
                        // 'sort'       => ['bought' => 'DESC'],
                        'virtual'    => ['Product'],
                    );

                    $boughtProducts += $this->modelProduct->getAll($filters);
                }

                $vars['boughtProducts'] = $boughtProducts;
            }

            $allProducts = $boughtProducts + $products + $this->modelProduct->getItems();
            // Load user group price
            if ($user instanceof VSUserEntity && !empty($allProducts)) {
                $modelUserGroupPrice = VSModel::load($this->modelProduct, 'UserGroupPrice');
                $modelUserGroupPrice->loadForProducts($allProducts);
            }

            // Load product attributes
            if (!empty($allProducts) && VSModule::checkInstall('Attribute')) {
                $modelAttribute = VSModel::load('Attribute');
                $modelAttribute->loadByObjects($allProducts);
            }

            // Request file image featured for all products
            VSFileHandler::requestFeatured('Product', VSArray::keys($allProducts));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        // Calculate cart total
        $cart->calculateTotal();
        // ddd($vars['promotionHandler']);
        $this->view->make($vars);
    }

    /**
     * Add an item to cart. This is pool function use array of data to process
     * for both get and post method.
     *
     * @param array $data
     */
    private function __addItem($data = [])
    {
        $productId = intval($data['product_id']);
        $quantity  = empty($data['quantity']) ? 1 : intval($data['quantity']);
        $isAjax    = $data['is_ajax'];
        
        // Check if current request is from ajax
        if ($isAjax) {
            $result = ['status' => true, 'message' => ''];
        }

        try {
            $product = $this->modelProduct->getItem($productId);
            // For configurable or bundle
            $productItems = [];
            // Configurable product process
            if ($product->getType() == VSProductType::CONFIGURABLE) {
                $configurableId = $data['configurable_id'];
                // If configurable id is empty
                if (empty($configurableId)) {
                    // Ajax pop up to choose configurable attribute
                    if ($isAjax) {
                        $result['config'] = true;
                        $result['html']   = $this->view->render(
                            'Product/Configurable/products.select', [
                            'product' => $product,
                            ], false
                        );

                        VSJson::response($result);
                    } else {
                        // Throw exception
                        throw new VSException('Bạn chưa chọn chi tiết sản phẩm cần mua', 'cart_configuration_empty');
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

            if (intval(VSSetting::s('cart_quantity_product_limit', 20)) > 0
                && ($itemQuantity + $quantity) > VSSetting::s('cart_quantity_product_limit', 20)
            ) {
                VSAlert::setError(
                    $this->lang->t(
                        'cart_add_quantity_over_limit',
                        'Bạn đã mua quá số lượng cho phép của mỗi sản phẩm trong một đơn hàng. Số lượng được điều chỉnh thành số lượng tối đa cho phép.'
                    )
                );
                VSRedirect::to('cart');
            }

            // Add to cart
            $cartItem   = $this->model->add($product, $quantity, $productItems);
            $successMsg = VSString::format(
                $this->lang->t('cart_add_product_success', 'Thêm <b>%d x %s</b> vào giỏ hàng thành công.'),
                $quantity, $product->getTitle()
            );
            // Trigger post add to cart
            VSEvent::deprecated(
                'cart/postAdd', [
                'alternate' => 'cart/addItem',
                'method' => __METHOD__,
                'line' => __FILE__.','.__LINE__
                ]
            );

            VSEvent::trigger('cart/postAddItem');

            // If request is not ajax calling, make redirection
            //ddd($cart);
            if (!$isAjax) {
                VSAlert::setSuccess($successMsg);
                // If return parameter is not passed
                if (empty($data['return'])) {
                    VSRedirect::to($this->request->vs(0));
                }

                VSRedirect::to($data['return']);
            }

            // If request is ajax calling
            $result['message']    = $successMsg;
            $result['quantity']   = $cart->quantity();
            $result['totalItems'] = $cart->totalItems();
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
        
        VSAlert::setError($errorMsg);
        // If return parameter is not passed
        if (empty($data['return'])) {
            VSRedirect::to('cart');
        }

        VSRedirect::to($data['return']);
    }

    public function add()
    {
        $this->__addItem(
            [
            'product_id'      => $this->request->vs(2),
            'configurable_id' => $this->request->get('configurable_id'),
            'quantity'        => $this->request->vs(3),
            'is_ajax'         => empty($this->request->get('ajax')) ? false : true,
            'return'          => $this->request->get('return'),
            ]
        );
    }

    public function postAdd()
    {
        $this->__addItem(
            [
            'product_id'      => $this->request->post('product_id'),
            'configurable_id' => $this->request->post('configurable_id'),
            'quantity'        => $this->request->post('quantity'),
            'is_ajax'         => empty($this->request->post('ajax')) ? false : true,
            'return'          => $this->request->post('return'),
            ]
        );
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
        VSEvent::trigger('cart/remove');
        // Set alert message
        VSAlert::setSuccess($this->lang->t('cart_clearAll_success', 'Đã xóa toàn bộ sản phẩm trong giỏ hàng thành công.'));
        // Redirect to parrent page
        VSRedirect::to($this->request->vs(0));
    }
    /**
     * Remove an item in cart
     */
    public function remove()
    {
        $itemId     = intval($this->request->vs(2));
        $subId  = intval($this->request->vs(3));

        try {
            $this->model->remove($itemId, $subId);
            $cart = $this->model->get();

            $modelProduct = VSModel::load('Product');
            $product = $modelProduct->getItem($itemId);
            
            VSAlert::setSuccess(
                VSString::format(
                    $this->lang->t('cart_item_remove_success', 'Sản phẩm <b>%s</b> đã được xóa khỏi giỏ hàng'),
                    $product->getTitle()
                )
            );

            // Clear applied coupon code if cart total is not valid.
            // Trigger post add to cart
            VSEvent::deprecated(
                'cart/remove', [
                'alternate' => 'cart/removeItem',
                'method' => __METHOD__,
                'line' => __FILE__.','.__LINE__
                ]
            );

            VSEvent::trigger('cart/removeItem');

            // Clear all cart data if there is no item
            if (empty($cart->items())) {
                $this->model->clear();
            }
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSAlert::setError($this->lang->t('cart_remove_product_fail', 'Xóa sản phẩm khỏi giỏ hàng thất bại.'));
            VSRedirect::to($this->request->vs(0));
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function postUpdate()
    {
        $data = $this->request->post();
        $this->model->update($data['product_amount']);
        VSEvent::trigger('cart/update');
        VSAlert::setSuccess($this->lang->t('cart_update_product_amount_success', 'Cập nhập số lượng sản phẩm trong giỏ hàng thành công.'));

        VSRedirect::to($this->request->vs(0));
    }
}
