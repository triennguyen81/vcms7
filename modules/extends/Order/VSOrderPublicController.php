<?php

/**
 * Class VSOrderPublicController
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

 
class VSOrderPublicController extends VSControllerPublic
{
    private static $__instance = null;
    const ORDER_IMG_PATH       = VS_UPLOAD_PATH . 'orders' . DS;
    const ORDER_IMG_URL        = VS_UPLOAD_URL . 'orders/';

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

        // create folder for order images
        VSDir::make(self::ORDER_IMG_PATH);

        $this->model         = VSModel::load($this);
        $this->modelItem     = VSModel::load($this->model, 'Item');
        $this->modelProduct  = VSModel::load('Product');
        $this->modelCategory = VSModel::load('category');
        $this->modelCart     = VSModel::load('cart');

        $this->modelUser = null;
        if (VSModule::checkInstall('User')) {
            $this->modelUser = VSModel::load('User');
        }

        // Module breadcrumb
        if (!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0) . '_show_module_breadcrumb', 1)) {
            $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . '_nav', ucfirst($this->request->vs(0))), $link);
        }
    }

    /**
     * Just using when order not required login and there is a submit form that input email.
     */
    public function postEmail()
    {
        $email = $this->request->post('email');
        VSRedirect::to('order/info/' . $email);
    }

    /**
     * User info confirmation before checking out.
     */
    public function info()
    {
        // Check user login
        $user = $this->checkLogin();

        // Just in case system not required login to checkout, there will be a previous form submit email
        if (null === $user) {
            $email = $this->request->vs(2);

            if (VSSetting::s('order_info_require_email', 0) == 1
            && empty($email) && null === $user) {
                VSAlert::setError($this->lang->t('order_require_email_message', 'Bạn phải nhập vào địa chỉ email trước khi tiến hành thanh toán.'));
                VSUserLoginHandler::set('return', 'order/info');
                VSRedirect::to('user/login');
            }
        } else {
            $modelAddress = VSModel::load('User', 'Address');
            $addressList = $modelAddress->getByUser($user);
        }

        $cart = $this->__loadCart($user);

        // Make captcha
        $captchaImg = '';
        if (empty($user) && VSSetting::s('order_use_captcha', 1)) {
            $captchaImg = VSCaptcha::create()->imageURL();
        }

        try {
            // This one just currently use for sites that save receiver info
            VSEvent::trigger('order/info', $cart, $user);
            // Clean all checking out cart to prevent some garbage
            // In case user check out but not submit payment yet
            $this->model->cleanCheckingOut();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->make([
            'cart'    => $cart,
            'captcha' => $captchaImg,
            'addressList' => $addressList,
            'user' => $user,

        ]);
    }

    /**
     * Detail action.
     */
    public function detail()
    {
        $user = VSUserLoginHandler::check();

        $id   = $this->request->vs(2);
        $vars = [];

        try {
            // Get & checking if order is valid
            $order = $this->model->getItem($id);
            if ($order->getUserId() != $user->getId()) {
                throw new VSException('Đơn hàng mà bạn muốn xem không tồn tại', 'order_not_exist');
            }
            // Get order items
            $items        = $this->modelItem->loadByOrder($order, true);
            $modelSubItem = VSModel::load($this->model, 'SubItem');
            $modelSubItem->loadSubItems($items);
            $addressModel = VSModel::load('Order','Address');
            $address = $addressModel->loadByOrder($order);
            $vars['order'] = $order;
            $vars['address'] = $address;
            //ddd($address);
            if (VSModule::checkInstall('Coin')) {
                // Get coin account
                $modelCoin           = VSModel::load('Coin');
                $vars['coinAccount'] = $modelCoin->getByUser($user);

                $modelCoinUsing    = VSModel::load($modelCoin, 'CoinUsing');
                $vars['coinUsing'] = $modelCoinUsing->getByOrderId($order->getId());
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
        //ddd($order);
        $this->view->make($vars);
    }

    /**
     * Order history action.
     */
    public function history()
    {
        $user = VSUserLoginHandler::check();

        $filters   = ['paging' => true];
        $orderFrom = $this->request->get('order_from');
        if (!empty($orderFrom)) {
            $from                  = VSDateTime::createFromFormat('d/m/Y H:i:s', $orderFrom . ' 00:00:00');
            $filters['order_from'] = $from->toDateTimeString();
        }

        $orderTo = $this->request->get('order_to');
        if (!empty($orderTo)) {
            $to                  = VSDateTime::createFromFormat('d/m/Y H:i:s', $orderTo . ' 24:00:00');
            $filters['order_to'] = $to->toDateTimeString();
        }

        $limit  = VSSetting::s('order_history_pagesize', 25);
        $orders = $this->model->getByUser($user, $filters, $limit);

        $this->view->addNav($this->lang->t('order_history_nav', 'Lịch sử đơn hàng'));
        $this->view->make(array(
            'orders' => $orders,
        ));
    }

    /**
     * Load cart informations.
     * Some process here commented temporary for upgrading of Sapakitchen.
     * Because it messed up with new flow of VCMS 7.5 standard.
     * @param  VSUserEntity $user - User to identify the group price.
     * @return VSCartEntity
     */
    private function __loadCart($user = null)
    {
        $cart = $this->modelCart->get();
        // Check if cart is empty
        if (empty($cart->items())) {
            VSAlert::setError($this->lang->t('order_cart_empty', 'Không có sản phẩm nào trong giỏ hàng để hoàn tất quá trình mua hàng'));
            VSRedirect::to('cart');
        }

        // Load products to cart
        $products = $this->modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));

        // if (VSModule::checkInstall('Promotion')
        //     && !empty($products)) {
        //     $modelPromotion = VSModel::load('Promotion');
        //     $modelPromotion->getActiveByProducts($products, VSDateTime::create()->toDateTimeString());
        // }

        if ($user instanceof VSUserEntity) {
            if (!empty($products)) {
                $modelUserGroupPrice = VSModel::load($this->modelProduct, 'UserGroupPrice');
                $modelUserGroupPrice->loadForProducts($products);
            }

            // if (VSModule::checkInstall('Coin')) {
            //     // Get coin account
            //     $modelCoin   = VSModel::load('Coin');
            //     $coinAccount = $modelCoin->getByUser($user);
            //     $this->view->addGlobal('coinAccount', $coinAccount);
            //
            //     // Get coin using of user
            //     $modelCoinUsing = VSModel::load($modelCoin, 'CoinUsing');
            //     $coinUsing      = $modelCoinUsing->getByUserId($user->getId());
            //     $this->view->addGlobal('coinUsing', $coinUsing);
            // }
        }

        // Load product attributes
        if (!empty($products) && VSModule::checkInstall('Attribute')) {
            $modelAttribute = VSModel::load('Attribute');
            $modelAttribute->loadByObjects($products);
        }

        $cart->calculateTotal();

        return $cart;
    }

    /**
     * Index action.
     */
    public function index()
    {
        VSRedirect::to('order/info');
    }

    private function __calculateCartItemSellPrice(VSCartItemEntity $cartItem)
    {
        // Temporary comment here
        // Sell price of product devided to quantity, wrong with configurable product
        // if (VSModule::checkInstall('Promotion')) {
        //     $promotionHandler = VSPromotionHandler::getInstance();
        //     $cartItemTotal    = $promotionHandler->calculateCartItemTotal($cartItem);
        //     return $cartItemTotal / $cartItem->quantity();
        // }

        return $cartItem->sellPrice();
    }

    private function __calculateCartItemTotal(VSCartItemEntity $cartItem)
    {
        // if (VSModule::checkInstall('Promotion')) {
        //     $promotionHandler = VSPromotionHandler::getInstance();
        //     return $promotionHandler->calculateCartItemTotal($cartItem);
        // }

        return $cartItem->total();
    }
    /**
     * Build order items from cart.
     * @param  VSCartEntity $cart.
     * @return array - List of order items data.
     */
    private function __buildOrderItems(VSCartEntity $cart)
    {
        VSFileHandler::requestFeatured('Product', $cart->productIds());
        $fileHandler = VSFileHandler::load();

        if (VSModule::checkInstall('Promotion')) {
            VSPromotionHandler::getInstance()->mapProducts($cart->getProducts());
        }

        $orderItems = [];
        foreach ($cart->items() as $productId => $item) {
            // Prevent null errors & item has no product
            if (
                !$item instanceof VSCartItemEntity
                || !$item->product() instanceof VSProductEntity
            ) {
                continue;
            }

            // Build item image
            $orderImgName = '';
            if ($fileHandler->getFeatured('Product', 'image', $productId)) {
                $productImgPath = $fileHandler->getFeatured('Product', 'image', $productId)->file()->getPath();

                if (VSFile::isValid($productImgPath)) {
                    $orderImgName = time() . '-' . VSString::getLast($productImgPath, DS);
                    $orderImgPath = self::ORDER_IMG_PATH . $orderImgName;

                    if (!copy($productImgPath, $orderImgPath)) {
                        VSDebug::logError('Lỗi copy file ' . $productImg . ' của sản phẩm [' . $item->product()->getName() . '] khi lưu đơn hàng.');
                        VSAlert::setError($this->lang->t('order_add_fail', 'Lưu đơn hàng thất bại.'));
                        // No need to break order process just by copying files fail
                        // VSRedirect::to(VSRequest::vs(0));
                    }
                }
            }

            $sellPrice = $this->__calculateCartItemSellPrice($item);
            
            $subItems = [];
            foreach ($item->subItems() as $subProductId => $subItem) {
                $subSellPrice = $subItem->product()->sellPrice() - $discount;

                $desc   = [];
                $desc[] = $subItem->product()->getSku();
                foreach ($subItem->product()->attributes() as $attribute) {
                    $desc[] = $attribute->entity()->publicTitle() . ': ' . $attribute->name();
                }

                $subItems[] = [
                    'product_id'  => $subProductId,
                    'title'       => $subItem->product()->getTitle(),
                    'description' => VSString::implode('. ', $desc),
                    'sku'         => $subItem->product()->getSku(),
                    'image'       => $orderImgName,
                    'price'       => $subItem->product()->getPrice(),
                    'sell_price'  => $subSellPrice,
                    'total'       => $subItem->total(),
                    'quantity'    => $subItem->quantity(),
                    'cost'        => $subItem->product()->getCost(),
                ];
            }

            $total        = $this->__calculateCartItemTotal($item);
            $orderItems[] = [
                'product_id'    => $productId,
                'title'         => $item->product()->getTitle(),
                'description'   => VSString::safeTruncate(VSString::stripTags($item->product()->getIntro()),512),
                'sku'           => $item->product()->getSku(),
                'image'         => $orderImgName,
                'price'         => $item->product()->getPrice(),
                'sell_price'    => $sellPrice,
                'total'         => $total,
                'quantity'      => $item->quantity(),
                'type'          => $item->product()->getType(),
                'subItems'      => $subItems,
                'cost'          => $item->product()->getCost(),
                'discount_note' => $item->getDiscountNote()->toDBDataType(),
            ];
        }

        return $orderItems;
    }

    /**
     * Check login before checking out. Some website required login, some not.
     *
     * @return void
     */
    public function checkLogin()
    {
        if (!VSModule::checkInstall('User')) {
            return null;
        }

        $user = VSUserLoginHandler::getLoggedIn();
        // Check if order not require login, just return user login result
        if (empty(VSSetting::s('order_require_login', 1))) {
            return $user;
        }

        if (null === $user) {
            VSAlert::setError($this->lang->t('order_require_login', 'Bạn cần phải đăng nhập để hoàn tất quá trình mua hàng'));
            VSSession::set('login_return', 'order');
            VSRedirect::to('user/login');
        }

        return $user;
    }

    /**
     * Build address from partial data.
     * @param  array  $data - Must have ward, district, province element.
     * @return array - Data after built address.
     */
    private function __buildAddress($data = [])
    {
        if (empty($data['province'])) {
            return $data;
        }

        $modelLocation = VSModel::load('Location');
        $apiLocation   = $modelLocation->getAPIController();

        $province = $apiLocation->getArea($data['province']);

        $areas = [];
        if (null !== $province) {
            $areas[] = $province->getTitle();
        }

        if (isset($data['district'])) {
            $district = $apiLocation->getArea($data['district']);
            if (null !== $district) {
                $areas[] = $district->getTitle();
            }
        }

        if (isset($data['ward'])) {
            $ward = $apiLocation->getArea($data['ward']);
            if (null !== $ward) {
                $areas[] = $ward->getTitle();
            }
        }

        $areas[] = $data['address'];
        krsort($areas);
        $data['address'] = VSString::implode(', ', $areas);

        return $data;
    }

    /**
     * Build order code.
     * @param  array  $data - Order data to build code.
     * @return string       - Built code.
     */
    private function __buildCode($data = [])
    {
        // Get code prefix
        $code = VSSetting::s('order_code_prefix', 'VSO');
        if (VSSetting::s('order_use_area_code', 0) == 0) {
            return $code;
        }
        // User address
        if (empty($data['address'])) {
            return $code;
        }

        $lastArea = $this->getLastArea($data['province']);
        if (null !== $lastArea) {
            $areaCode = VSSetting::s('order_area_code_' . $lastArea->getId(), $lastArea->getId());
        } else {
            $areaCode = VSSetting::s('order_default_area_code', 1);
        }

        $code .= $areaCode;

        return $code;
    }

    /**
     * Validate order info like name, email, phone, address and areas.
     * @return array - Error list.
     */
    private function __validateOrderAreas($data = [], $type = '')
    {
        if (empty($type)) {
            $type = 'user';
        }

        $typeText = $this->lang->t('order_validate_type_' . $type, 'đặt hàng');

        $errors = [];
        if (empty($data['province'])) {
            $errors[] = sprintf($this->lang->t('order_empty_' . $type . '_province', 'Bạn chưa chọn Tỉnh thành cho thông tin %s'), $typeText);
        }
        if (empty($data['district'])) {
            $errors[] = sprintf($this->lang->t('order_empty_' . $type . '_district', 'Bạn chưa chọn Quận/Huyện cho thông tin %s'), $typeText);
        }
        if (empty($data['ward'])) {
            $errors[] = sprintf($this->lang->t('order_empty_' . $type . '_ward', 'Bạn chưa chọn Phường/Xã thông tin %s'), $typeText);
        }

        return $errors;
    }

    /**
     * Process posting order information.
     */
    public function postInfo()
    {
        // Check user login

        $user = $this->checkLogin();
        // Get data from post
        $data   = $this->request->post();
        //ddd($data);
        $errors = [];
        $valid  = [
            'name'  => 'required',
            'phone' => 'required',
            'email' => 'required|valid_email',
        ];

        // Validate user input info
        // If user just input one of address field, all other related fields must be input
        if (VSSetting::s('order_check_area', 1)) {
            // If user input info then validate
            if (isset($data['user'])) {
                $errors = $this->__validateOrderAreas($data['user']);
            }
        }

        // Auto fill user data if user is logged in
        $userInfo = [];
        if ($user instanceof VSUserEntity) {
            $userInfo = [
                'name'     => trim($user->name()),
                'phone'    => $user->getPhone(),
                'email'    => $user->getEmail(),
                'address'  => $user->getAddress(),
                'province' => $user->getProvince(),
                'district' => $user->getDistrict(),
                'ward'     => $user->getWard(),
            ];

            $data['user_id'] = $user->getId();
            if (empty($data['user']['address'])) {
                $data['user']['address'] = $user->getAddress();
            }
            //ddd($userInfo);
            // Coin using
            $coinUsingAmount = 0;
            if (VSModule::checkInstall('Coin')) {
                $modelCoin      = VSModel::load('Coin');
                $modelCoinUsing = VSModel::load($modelCoin, 'CoinUsing');
                $coinUsing      = $modelCoinUsing->getByUserId($user->getId());
                if ($coinUsing !== false) {
                    $coinUsingAmount = $coinUsing->getAmount();
                }
            }

            // Calculate coin value with promotion
            /*if (VSModule::checkInstall('Promotion')) {
            $modelPromotion = VSModel::load('Promotion');
            $promotions     = $modelPromotion->getActiveCoinPromotionsByTime(VSDateTime::create()->toDateTimeString());
            $promotion      = current($promotions);
            }*/

            // Default value
            $coinToValue = VSSetting::s('coin_to_value', 5);
            if (!empty($promotion)) {
                if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                    $usedCoinValue = $coinUsingAmount * ($coinToValue + $promotion->getValue());
                } else {
                    $usedCoinValue = $coinUsingAmount * ($coinToValue * $promotion->getValue() / 100);
                }
            } else {
                $usedCoinValue = $coinUsingAmount * $coinToValue;
            }
        } // If user not logged in, verify captcha
        elseif (VSSetting::s('order_use_captcha', 1) && !VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng');
        }

        // Validate receiver input info
        // If receiver is not set, mean there are some sites doesn't need to use these fields in form
        if (isset($data['receiver']) && !empty($data['receiver']['province'])) {
            if (VSSetting::s('order_check_area', 1)) {
                $errors = VSArray::merge($errors, $this->__validateOrderAreas($data['receiver'], 'receiver'));
            }

            $valid['receiver_name']    = 'required';
            $valid['receiver_email']   = 'required|valid_email';
            $valid['receiver_phone']   = 'required';
            $valid['receiver_address'] = 'required';
        }

        // Validate billing input info
        // If billing is not set, mean there are some sites doesn't need to use these fields in form
        if (isset($data['billing']) && !empty($data['receiver']['province'])) {
            if (VSSetting::s('order_check_area', 1)) {
                $errors = VSArray::merge($errors, $this->__validateOrderAreas($data['billing'], 'billing'));
            }

            $valid['billing_name']    = 'required';
            $valid['billing_email']   = 'required|valid_email';
            $valid['billing_phone']   = 'required';
            $valid['billing_address'] = 'required';
        }

        // Compile user info
        if (empty($errors)) {
            if (!isset($data['user'])) {
                $userInfo = $this->__buildAddress($userInfo);
            } else {
                $userInfo = $this->__buildAddress($data['user']);
            }
        }

        // Compile receiver info
        // If receiver info has not been input, use user info
        if (!empty($data['receiver_info'])) {
            $receiver = $this->__buildAddress($data['receiver']);
        } else {
            $receiver = $userInfo;
        }

        // Compile billing info
        // If billing info has not been input, user user info
        if (!empty($data['billing_info'])) {
            $billing = $this->__buildAddress($data['billing']);
        } else {
            $billing = $userInfo;
        }
        // Trim all elements
        $userInfo = VSArray::trim($userInfo);
        $receiver = VSArray::trim($receiver);
        $billing  = VSArray::trim($billing);

        $data += $this->__compileInfo($userInfo);
        $data += $this->__compileInfo($billing, 'billing_');
        $data += $this->__compileInfo($receiver, 'receiver_');

        if (!empty($data['need_invoice'])) {
            $data += $this->__compileInfo($data['company'], 'company_');
            $valid += array(
                'company_name'     => 'required',
                'company_address'  => 'required',
                'company_tax_code' => 'required',
            );
        }

        $postData = $data;
        $data     = $this->validate->run($data, $valid);
        $errors   = VSArray::merge($errors, $this->validate->getErrors($this));

        $userData = [];
        if (!empty($data['update_address']) && $user instanceof VSUserEntity) {
            $userData = array(
                'phone'   => $userInfo['phone'],
                'email'   => $userInfo['email'],
                'address' => $userInfo['address'],
            );
            // For version 1.1
            if (!isset($data['first_name']) && !isset($data['last_name'])) {
                $userData['first_name'] = VSString::getLast($userInfo['name'], ' ');
                $userData['last_name']  = VSString::removeLast($userInfo['name'], ' ');
            } else {
                $userData['first_name'] = $data['first_name'];
                $userData['last_name']  = $data['last_name'];
            }

            $valid = array(
                'first_name' => 'required',
                'last_name'  => 'required',
                'email'      => 'required|valid_email',
                'phone'      => 'required',
                'address'    => 'required',
            );

            $userData = $this->validate->run($userData, $valid);
            $errors   = VSArray::merge($errors, $this->validate->getErrors($this));
        }

        // Get cart
        if (empty($receiver['address'])) {
            $receiver['address'] = '';
        }

        $cart = $this->__loadCart($user);
        if (empty($errors)) {
            try {
                // Update address
                if (!empty($userData)) {
                    $this->modelUser->edit($user->getId(), $userData);
                }

                // Build order items' data
                $data['items'] = $this->__buildOrderItems($cart);
                // Build order code
                $data['code']   = $this->__buildCode($data);
                $data['status'] = VSOrderStatus::CHECKING_OUT;
                $data['total']  = $cart->total();

                if (empty($data['receiver'])) {
                    $data['receiver'] = $this->request->post('receiver');
                }

                $data['token'] = VSCookie::system();
                // Calculate shipping fee
                if (VSModule::checkInstall('Shipping')) {
                    $modelShipping        = VSModel::load('Shipping');
                    $data['shipping_fee'] = $modelShipping->calculate([
                        'province' => $data['receiver_province'],
                        'district' => $data['receiver_district'],
                        'ward'     => $data['receiver_ward'],
                    ]);
                }

                $this->model->start();
                $orderId = $this->model->add($data);
                $this->model->end();

                $order = $this->model->getItem($orderId);

                // $this->modelCart->clear();
                VSRedirect::to('order/payment');
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $captchaImg = '';
            if (empty($user)) {
                $captchaImg = VSCaptcha::create()->imageURL();
            }

            $vars = [
                'cart'     => $cart,
                'captcha'  => $captchaImg,
                'postData' => $postData,
            ];

            VSEvent::trigger('order/receiver/postinfo');

            VSAlert::setError($errors);
            $this->view->render('Order/info', $vars);
        }
    }

    private function __compileInfo($data, $prefix = '')
    {
        $result = [];
        foreach ($data as $k => $v) {
            $result[$prefix . $k] = $v;
        }

        return $result;
    }

    /**
     * Payment form action.
     */
    public function payment()
    {
        $user = $this->checkLogin();
        try {
            $order = $this->model->getLastCheckingOut();
            $items = $this->modelItem->loadByOrder($order);
            $cart  = $this->__loadCart($user);

            $modelSubItem = VSModel::load($this->model, 'SubItem');
            $modelSubItem->loadSubItems($items);

            // Calculate shipping fee
            if (VSModule::checkInstall('Shipping')) {
                $modelShipping = VSModel::load('Shipping');
                $shippingData  = array(
                    'wardId'     => $order->getReceiverWard(),
                    'districtId' => $order->getReceiverDistrict(),
                    'provinceId' => $order->getReceiverProvince(),
                    'amount'     => $order->getTotal(),
                );
                $shippingFee = $modelShipping->calculate($shippingData);
            }

            $coinUsingAmount = 0;
            if (VSModule::checkInstall('Coin') && null !== $user) {
                $modelCoin      = VSModel::load('Coin');
                $modelCoinUsing = VSModel::load($modelCoin, 'CoinUsing');
                $coinUsing      = $modelCoinUsing->getByUserId($user->getId());
                if ($coinUsing !== false) {
                    $coinUsingAmount = $coinUsing->getAmount();
                }
            }
            // Calculate coin value with promotion
            // if (VSModule::checkInstall('Promotion')) {
            //     $modelPromotion = VSModel::load('Promotion');
            //     $promotions     = $modelPromotion->getActiveCoinPromotionsByTime(VSDateTime::create()->toDateTimeString());
            //     $promotion      = current($promotions);
            // }

            // Default value
            $coinToValue = VSSetting::s('coin_to_value', 5);
            if (!empty($promotion)) {
                if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                    $usedCoinValue = $coinUsingAmount * ($coinToValue + $promotion->getValue());
                } else {
                    $usedCoinValue = $coinUsingAmount * ($coinToValue * $promotion->getValue() / 100);
                }
            } else {
                $usedCoinValue = $coinUsingAmount * $coinToValue;
            }

            $vars = [
                'cart'        => $cart,
                'order'       => $order,
                'shippingFee' => $shippingFee,
            ];

            $totalCartDiscount = 0;

            if (VSModule::checkInstall('Promotion')) {
                $promotionHandler  = VSPromotionHandler::getInstance();
                $totalCartDiscount = $promotionHandler->totalDiscount() + $usedCoinValue;

                // if ($promotionHandler->getInputCouponCode()) {
                //     if ($promotionHandler->getInputCouponCode()->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
                //         $discountByMultiCode = (($cart->total() - $totalCartDiscount) * $promotionHandler->getInputCouponCode()->getValue() / 100);
                //     }
                // }

                $vars['promotionHandler'] = $promotionHandler;
            }

            VSEvent::trigger('Order/payment');
            
            $this->view->make($vars);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('order');
        }
    }

    /**
     * Same as ipn but post method.
     */
    public function postIpn()
    {
        $this->ipn();
    }

    /**
     * Instant payment notification response to payment gateway.
     */
    public function ipn()
    {
        // $user = $this->checkLogin();

        try {
            // Payment gateway
            $gatewayName = $this->request->vs(2);
            $gateway     = $this->__getGateway($gatewayName);
            $gateway->ipnProcess($this);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
        }

        $gateway->ipnError($this);
    }

    /**
     * Payment return process action and announce to user.
     */
    public function paymentReturn()
    {
        $user = $this->checkLogin();
        $order = null;
        try {
            $this->model->start();
            // Payment gateway
            $gatewayName = $this->request->vs(2);
            $gateway     = $this->__getGateway($gatewayName);
            $order       = $gateway->finalize($this);

            $items        = $this->modelItem->loadByOrder($order, true);
            $modelSubItem = VSModel::load($this->model, 'SubItem');
            $modelSubItem->loadSubItems($items);
            $order->addItems($items);
            // Added by Truyen for market place
            // Commented by Tony Nguyen
            // $modelOrderAddress=VSModel::load($this->model, 'Address');
            // $address = $modelOrderAddress->loadByOrder($order);
            // foreach ($address as $value) {
            //     if ($value->getType()==1) {
            //         $shippingAddress = $value;
            //     }
            //     else{
            //         $billingAddress=$value;
            //     }
            // }
            
            // Adding promotion logs
            $cart = $this->modelCart->get();
            VSEvent::trigger('order/paymentreturn', $order, $user, $cart);

            // Clearing cart
            $this->modelCart->clear();

            $this->model->end();
            // Update shipping fee & create order shipping service
            // This can be reference shipchung api
            // if (VSSetting::s('order_shipping_tracking', 0)) {
            //     $shippingController = $this->__getShippingController();
            //     $shippingFee        = $shippingController->create($order);
            //     $this->model->edit($order->getId(), array(
            //         'shipping_fee'  => $shippingFee,
            //         'tracking_code' => $order->getTrackingCode(),
            //     ));
            //
            //     $order->setShippingFee($shippingFee);
            // }

            if ($order->getStatus() == VSOrderStatus::PENDING_PAID) {
                VSAlert::setSuccess($this->lang->t('order_paid_success', 'Bạn đã hoàn tất việc đặt hàng và thanh toán thành công. Chúng tôi sẽ xử lý đơn hàng và phản hồi trong thời gian sớm nhất.'));
            } else {
                VSAlert::setSuccess($this->lang->t('order_unpaid_success', 'Bạn đã hoàn tất việc đặt hàng và đang chờ hoàn tất xử lý thanh toán. Chúng tôi sẽ xử lý đơn hàng và phản hồi trong thời gian sớm nhất.'));
            }

            $message = $this->view->render('Order/email', array(
                'order'            => $order,
                'promotionHandler' => VSModule::checkInstall('Promotion') ? VSPromotionHandler::getInstance() : '',
            ), false);

            $mail = VSMail::getInstance();
            $mail->addTo($order->getEmail(), $order->getName());
            $mail->addTo(VSSetting::s('order_admin_email', 'tuananh@vietsol.net'), VSSetting::s('order_admin_name', 'Ban quản lý Đơn hàng'));

            // Send by area
            if (VSSetting::s('order_mail_area_admin', 0)) {
                // Get last area
                $lastArea = $this->getLastArea($order->getReceiverProvince());

                $areaEmail = VSSetting::s('order_default_area_email', 'tuananh@vietsol.net');
                if (null !== $lastArea) {
                    // Send mail with specific area
                    $areaEmail = VSSetting::s('order_area_email_' . $lastArea->getId(), 'tuananh@vietsol.net');
                }

                $mail->addTo($areaEmail, 'Sapa Kitchen');
            }

            $subject = VSSetting::s('order_email_title', 'Thông tin đặt hàng') . ': ' . $order->getCode();
            $mail->setSubject($subject);
            $mail->setMessage($message);
            $mail->send();
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        $this->view->render('order/return', array(
            'order'            => $order,
            'userLoggedIn'     => $user,
            'cart'             => $cart,
            'promotionHandler' => VSModule::checkInstall('Promotion') ? VSPromotionHandler::getInstance() : '',
            // 'billing' => $billingAddress,
            // 'shipping' => $shippingAddress,
        ));
    }

    /**
     * Get last area object by an area.
     * @param  int $areaId - Id of area to get last area.
     * @return VSLocationAreaEntity
     */
    public function getLastArea($areaId = 0)
    {
        if (empty($areaId)) {
            return null;
        }

        $modelLocation     = VSModel::load('Location');
        $modelLocationArea = VSModel::load($modelLocation, 'Area');

        $lastArea = null;
        $area     = $modelLocationArea->getItem($areaId);
        $lastArea = VSArray::first($modelLocationArea->getPath($area->getId()));

        return $lastArea;
    }

    /**
     * Get payment getway.
     * @param  string $gatewayName - Gateway name.
     * @return VSPaymentGateway
     */
    private function __getGateway($gatewayName = '')
    {
        $gatewayName      = ucfirst($gatewayName);
        $gatewayClassName = 'VS' . $gatewayName;
        $gatewayPath      = __DIR__ . DS . 'Gateway' . DS . $gatewayName . DS . $gatewayClassName . PHP_EXT;

        if (!VSFile::exists($gatewayPath)) {
            throw new VSException(
                'Hệ thống không hỗ trợ phương thức thanh toán mà bạn chọn',
                'order_gateway_not_supported'
            );
        }

        require_once __DIR__ . DS . 'Gateway' . DS . 'VSGatewayInterface' . PHP_EXT;
        require_once __DIR__ . DS . 'Gateway' . DS . 'VSPaymentGateway' . PHP_EXT;
        require_once $gatewayPath;
        $gateway = $gatewayClassName::getInstance();

        if (!$gateway instanceof VSGatewayInterface) {
            throw new VSException('Cổng thanh toán không hợp lệ', 'order_invalid_payment_gateway');
        }

        return $gateway;
    }

    /**
     * Post payment processing.
     */
    public function postPayment()
    {

        $user = $this->checkLogin();
        //ddd($this->request->post());
        try {
            // Payment gateway
            $gatewayName = $this->request->post('gateway');

            $gateway = $this->__getGateway($gatewayName);
            $gateway->process($this);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('order/payment');
        }
    }
    public function addressSelect()
    {
        // Check user login
        $user = false;
        $user = $this->checkLogin();
        //$userId = $user->getId();
        if ($user === false) {
            $email = $this->request->vs(2);

            if (
                VSSetting::s('order_info_require_email', 0) == 1
                && empty($email) && null === $user
            ) {
                VSAlert::setError($this->lang->t('order_require_email_message', 'Bạn phải nhập vào địa chỉ email trước khi tiến hành thanh toán.'));
                VSUserLoginHandler::set('return', 'order/addressselect');
                VSRedirect::to('user/login');
            }
        } else {
            $modelAddress = VSModel::load('User', 'Address');
            $addressList = $modelAddress->getByUser($user);
        }
        $cart = $this->__loadCart($user);

        // Make captcha
        $captchaImg = '';
        if (empty($user) && VSSetting::s('order_use_captcha', 1)) {
            $captchaImg = VSCaptcha::create()->imageURL();
        }

        
        $this->view->render('Order/address.select', array(
            'cart'    => $cart,
            'captcha' => $captchaImg,
            'addressList' => $addressList,
            'user' => $user,

        ));
    }
    public function postAddressSelect()
    {
        $user = $this->checkLogin();
        $data = $this->request->post();
        $modelAddress = VSModel::load('User', 'Address');
        $address = VSUserAddressEntity::getInstance();
        $addressId = $data['address_id'];
        if (empty($addressId)) {
            $data['user_id'] = $user->getId();
            $addressId = $modelAddress->add($data);
        }
        $order['recive_id']=$addressId;
        VSSession::set('order',$order);
        VSRedirect::to('order/shipoptionselect');
    }
    public function shipOptionSelect(){
        $user = $this->checkLogin();
        $modelAddress = VSModel::load('User', 'Address');
        $order=VSSession::get('order');
        $recive_id=$order['recive_id'];
        $cart = $this->__loadCart($user);
        $billing_id=empty($order['billing_id']) ? $order['recive_id']:$order['billing_id'];
        //ddd($addressId);
        $recive = $modelAddress->getItem($recive_id);
        $billing = $modelAddress->getItem($billing_id);
        $modelAddress = VSModel::load('User', 'Address');
        $addressList = $modelAddress->getByUser($user);
        //ddd($cart);
        $this->view->render('Order/billing.select', array(
            'recive' => $recive,
            'billing' => $billing,
            'addressList' => $addressList,
            'cart'=>$cart,
        ));
    }
    public function postChangeAddress(){
        $order=VSSession::get('order');
        $data=$this->request->post();
        if ($data['address_type']=='billing') {
            $order['billing_id']=$data['address_id'];
        }
        if ($data['address_type']=='recive') {
            $order['recive_id']=$data['address_id'];
        }
        
        VSSession::set('order',$order);
        VSRedirect::to('order/shipoptionselect');
    }
    public function postShipOptionSelect(){
        $user = $this->checkLogin();
        $modelAddress = VSModel::load('User', 'Address');
        $modelOrderAddress=VSModel::load($this->model, 'Address');
        $orderInfo=VSSession::get('order');
        //ddd($orderInfo);
        $billing_id=empty($orderInfo['billing_id']) ? $orderInfo['recive_id']:$orderInfo['billing_id'];
        $billingAddress= $modelAddress->getItem($billing_id);
        $reciveAddress=$modelAddress->getItem($orderInfo['recive_id']);
        $dataBilling=[];
        foreach ($billingAddress->toArray(true) as $key => $value) {
            if($key=='fullName') $key='full_name';
            if($key=='zipCode') $key='zip_code';
            if($key=='address2') $key='address_2';
            if($key=='addressInstruction') $key='address_instruction';
            $dataBilling[$key]=$value;
        }
        $dataRecive=[];
        foreach ($reciveAddress->toArray(true) as $key => $value) {
            if($key=='fullName') $key='full_name';
            if($key=='zipCode') $key='zip_code';
            if($key=='address2') $key='address_2';
            if($key=='addressInstruction') $key='address_instruction';
            $dataRecive[$key]=$value;
        }
        // Trim all elements
        
        $data=[];
        $data['user_id']=$user->getId();
        $data['name']=$user->getName();
        $data['email']=$user->getEmail();
        $data['address']=$user->getAddress();
        $cart = $this->__loadCart($user);
        // Build order items' data
        $data['items'] = $this->__buildOrderItems($cart);
        // Build order code
        $data['code']   = $this->__buildCode($data);
        $data['status'] = VSOrderStatus::CHECKING_OUT;
        $data['total']  = $cart->total();
        $data['token'] = VSCookie::system();
        $data['billing_name']=$dataBilling['full_name'];
        $data['billing_phone']=$dataBilling['phone'];
        $data['billing_email']=$user->getEmail();
        $data['billing_address']=$dataBilling['address'];
        $data['receiver_name']=$dataRecive['full_name'];
        $data['receiver_email']=$user->getEmail();
        $data['receiver_address']=$dataRecive['address'];
        $data['receiver_phone']=$dataRecive['phone'];
        $this->model->start();
        $orderId = $this->model->add($data);
        $dataRecive['order_id']=$orderId;
        $dataRecive['type']= 1;
        $dataBilling['order_id']=$orderId;
        $dataBilling['type']= 2;
        $modelOrderAddress->add($dataRecive);
        $modelOrderAddress->add($dataBilling);
        VSSession::forget('order');
        
        foreach ($cart->items() as $item) {
            $modelProduct = VSModel::load('Product','',true);
            $modelProduct->increaseBought($item->product(),$item->quantity());
        }
        $this->model->end();
        
        VSRedirect::to('order/payment');
    }
    public function paymentSelect(){
        $orderId=$this->request->vs(2);
        $order = $this->model->getItem($orderId);
        $modelOrderAddress=VSModel::load($this->model, 'Address');
            $billingAddress = $modelOrderAddress->loadByOrder($order,2);
            $shippingAddress = $modelOrderAddress->loadByOrder($order,1);
        ddd($shippingAddress);
        $this->view->render('Order/payment', array(
            'order' => $order,
            
        ));
    }
    
}
