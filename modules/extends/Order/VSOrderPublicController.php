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
    const ORDER_IMG_URL        = VS_UPLOAD_URL . "orders/";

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
        $this->modelItem     = VSModel::load($this->model, "Item");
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
            $this->view->addNav($this->lang->t($this->request->vs(0) . "_nav", ucfirst($this->request->vs(0))), $link);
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

    public function postCalculateShipping()
    {
        $data   = $this->request->post();
        $result = array('status' => true);

        try {
            $shippingController = $this->__getShippingController();
            $shippingFee        = $shippingController->calculate($data);
            $result['number']   = $shippingFee;
            $result['text']     = number_format($shippingFee) . " " . $this->lang->t('global_currency', "đ");
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postShippingArea()
    {
        $areaId    = $this->request->post('areaId');
        $customVar = $this->request->post('customVar');
        $result    = array('status' => true, 'message' => '');

        try {
            $shippingController = $this->__getShippingController();
            $areas              = $shippingController->getAreas($areaId, $customVar);

            $data = array();
            foreach ($areas as $area) {
                $data[$area->getId()] = $area->getTitle();
            }

            $result['areas'] = $data;
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * User info confirmation before checking out.
     */
    public function info()
    {
        // Check user login
        $user = $this->checkLogin();
        // Just in case system not required login to checkout, there will be a previous form submit email
        $email = $this->request->vs(2);

        if (VSSetting::s('order_info_require_email', 0) == 1
            && empty($email) && false === $user) {
            VSAlert::setError(array($this->lang->t('order_require_email_message', "Bạn phải nhập vào địa chỉ email")));
            VSSession::set('login_return', 'order/info');
            VSRedirect::to('user/login');
        }

        $cart = $this->__loadCart($user);

        // Make captcha
        $captchaImg = "";
        if (empty($user)) {
            $captchaImg = VSCaptcha::create()->imageURL();
        }

        try {
            VSEvent::trigger('order/receiver/info', $user);
            // Clean all checking out cart
            $this->model->cleanCheckingOut();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->make(array(
            'cart'    => $cart,
            'captcha' => $captchaImg,
        ));
    }

    /**
     * Detail action.
     */
    public function detail()
    {
        $user = $this->modelUser->getLoggedIn();

        if (empty($user)) {
            VSRedirect::to('user/login');
        }

        $id   = $this->request->vs(2);
        $vars = array();

        try {
            // Get & checking if order is valid
            $order = $this->model->getItem($id);
            if ($order->getUserId() != $user->getId()) {
                throw new VSException("Đơn hàng mà bạn muốn xem không tồn tại", 'order_not_exist');
            }
            // Get order items
            $items        = $this->modelItem->getByOrderId($order->getId());
            $modelSubItem = VSModel::load($this->model, "SubItem");
            $modelSubItem->loadSubItems($items);
            $order->addItems($items);
            $vars['order'] = $order;

            if (VSModule::checkInstall("Coin")) {
                // Get coin account
                $modelCoin           = VSModel::load("Coin");
                $vars['coinAccount'] = $modelCoin->getByUser($user);

                $modelCoinUsing    = VSModel::load($modelCoin, "CoinUsing");
                $vars['coinUsing'] = $modelCoinUsing->getByOrderId($order->getId());
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->make($vars);
    }

    /**
     * Order history action.
     */
    public function history()
    {
        $user = $this->modelUser->getLoggedIn();

        if (empty($user)) {
            VSRedirect::to('user/login');
        }

        $filters   = array('paging' => true);
        $orderFrom = $this->request->get('order_from');
        if (!empty($orderFrom)) {
            $from                  = VSDateTime::createFromFormat('d/m/Y H:i:s', $orderFrom . " 00:00:00");
            $filters['order_from'] = $from->toDateTimeString();
        }

        $orderTo = $this->request->get('order_to');
        if (!empty($orderTo)) {
            $to                  = VSDateTime::createFromFormat('d/m/Y H:i:s', $orderTo . " 24:00:00");
            $filters['order_to'] = $to->toDateTimeString();
        }

        $limit  = VSSetting::s("order_history_pagesize", 25);
        $orders = $this->model->getByUser($user, $filters, $limit);

        $this->view->addNav($this->lang->t('order_history_nav', 'Lịch sử đơn hàng'));
        $this->view->make(array(
            'orders' => $orders,
        ));
    }

    private function __getShippingController()
    {
        $shippingName           = VSString::toTitle(VSSetting::s('order_shipping_api', 'Internal'));
        $shippingClassName      = "VS" . $shippingName . "Shipping";
        $shippingControllerPath = __DIR__ . DS . "Shipping" . DS . $shippingName . DS . $shippingClassName . PHP_EXT;

        if (!VSFile::exists($shippingControllerPath)) {
            throw new VSException(
                "Hệ thống không hỗ trợ hình thức shipping mà bạn chọn",
                'order_shipping_not_supported'
            );
        }

        // Require necessary files
        require_once __DIR__ . DS . "Shipping" . DS . "VSShippingInterface" . PHP_EXT;
        require_once __DIR__ . DS . "Shipping" . DS . "VSShipping" . PHP_EXT;
        require_once __DIR__ . DS . "Shipping" . DS . "VSShippingEntity" . PHP_EXT;
        require_once __DIR__ . DS . "Shipping" . DS . "VSShippingEntityInterface" . PHP_EXT;
        require_once $shippingControllerPath;

        $shippingController = new $shippingClassName;
        if (!$shippingController instanceof VSShippingInterface) {
            throw new VSException("Hình thức shipping không hợp lệ", 'order_invalid_shipping');
        }

        return $shippingController;
    }

    private function __loadCart($user = null)
    {
        $cart = $this->modelCart->get();
        // Check if cart is empty
        if (empty($cart->items())) {
            VSAlert::setError($this->lang->t('order_cart_empty', "Không có sản phẩm nào trong giỏ hàng để hoàn tất quá trình mua hàng"));
            VSRedirect::to('cart');
        }

        // Load products to cart
        $products = $this->modelProduct->getByIds($cart->productIds());
        $cart->addProducts($products);
        VSFileHandler::requestFeatured('Product', VSArray::keys($products));

        if (VSModule::checkInstall("Promotion")
            && !empty($products)) {
            $modelPromotion = VSModel::load("Promotion");
            $modelPromotion->getActiveByProducts($products, VSDateTime::create()->toDateTimeString());
        }

        if ($user instanceof VSUserEntity) {
            if (!empty($products)) {
                $modelUserGroupPrice = VSModel::load($this->modelProduct, "UserGroupPrice");
                $modelUserGroupPrice->loadForProducts($products);
            }

            if (VSModule::checkInstall("Coin")) {
                // Get coin account
                $modelCoin   = VSModel::load("Coin");
                $coinAccount = $modelCoin->getByUser($user);
                $this->view->addGlobal('coinAccount', $coinAccount);

                // Get coin using of user
                $modelCoinUsing = VSModel::load($modelCoin, "CoinUsing");
                $coinUsing      = $modelCoinUsing->getByUserId($user->getId());
                $this->view->addGlobal('coinUsing', $coinUsing);
            }
        }

        // Load product attributes
        if (!empty($products) && VSModule::checkInstall('Attribute')) {
            $attributeModel = VSModel::load('Attribute');
            $attributeModel->loadByObjects($products);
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
        // if(VSModule::checkInstall('Promotion')) {
        //     $promotionHandler = VSPromotionHandler::getInstance();
        //     return $promotionHandler->calculateCartItemTotal($cartItem);
        // }

        return $cartItem->sellPrice();
    }

    private function __calculateCartItemTotal(VSCartItemEntity $cartItem)
    {
        if (VSModule::checkInstall('Promotion')) {
            $promotionHandler = VSPromotionHandler::getInstance();
            return $promotionHandler->calculateCartItemTotal($cartItem);
        }

        return $cartItem->total();
    }
    /**
     * Build order items from cart.
     * @param  VSCartEntity $cart.
     * @return array - List of order items data.
     */
    private function __buildOrderItems(VSCartEntity $cart)
    {
        // $productImgs = VSFile::getInstance()->getRepresentative('Product', $cart->productIds());
        VSFileHandler::requestFeatured('Product', $cart->productIds());
        $fileHandler = VSFileHandler::load();

        $orderItems = array();
        foreach ($cart->items() as $productId => $item) {
            // Prevent null errors
            if (!$item instanceof VSCartItemEntity) {
                continue;
            }
            // If item has no product
            if (!$item->product() instanceof VSProductEntity) {
                continue;
            }

            $orderImgName = "";
            if ($fileHandler->getFeatured('Product', 'image', $productId)) {
                $productImgPath = $fileHandler->getFeatured('Product', 'image', $productId)->file()->getPath();

                if (VSFile::isValid($productImgPath)) {
                    $orderImgName = time() . '-' . VSString::getLast($productImgPath, DS);
                    $orderImgPath = self::ORDER_IMG_PATH . $orderImgName;

                    if (!copy($productImgPath, $orderImgPath)) {
                        VSDebug::logError("Lỗi copy file [$productImg] của sản phẩm [{$item->product()->getName()}] khi lưu đơn hàng.");
                        VSAlert::setError($this->lang->t('order_add_fail', 'Lưu đơn hàng thất bại.'));
                        VSRedirect::to(VSRequest::vs(0));
                    }
                }
            }

            $sellPrice = $this->__calculateCartItemSellPrice($item);

            $subItems = array();
            foreach ($item->subItems() as $subProductId => $subItem) {
                $subSellPrice = $subItem->product()->sellPrice() - $discount;

                $desc   = array();
                $desc[] = $subItem->product()->getSku();
                foreach ($subItem->product()->attributes() as $attribute) {
                    $desc[] = $attribute->entity()->publicTitle() . ": " . $attribute->name();
                }

                $subItems[] = array(
                    'product_id'  => $subProductId,
                    'title'       => $subItem->product()->getTitle(),
                    'description' => VSString::implode(". ", $desc),
                    'sku'         => $subItem->product()->getSku(),
                    'image'       => $orderImgName,
                    'price'       => $subItem->product()->getPrice(),
                    'sell_price'  => $subSellPrice,
                    'total'       => $subItem->total(),
                    'quantity'    => $subItem->quantity(),
                );
            }

            $total        = $this->__calculateCartItemTotal($item);
            $orderItems[] = array(
                'product_id'  => $productId,
                'title'       => $item->product()->getTitle(),
                'description' => $item->product()->getIntro(),
                'sku'         => $item->product()->getSku(),
                'image'       => $orderImgName,
                'price'       => $item->product()->getPrice(),
                'sell_price'  => $sellPrice,
                'total'       => $total,
                'quantity'    => $item->quantity(),
                'type'        => $item->product()->getType(),
                'subItems'    => $subItems,
            );
        }

        return $orderItems;
    }

    public function checkLogin()
    {
        $user = $this->modelUser->getLoggedIn();
        // Check if order not require login
        if (empty(VSSetting::s('order_require_login', 1))) {
            return $user;
        }

        if ($user === false) {
            VSAlert::setError($this->lang->t('order_require_login', "Bạn cần phải đăng nhập để hoàn tất quá trình mua hàng"));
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
    private function __buildFullAddress($data = array())
    {
        if (empty($data['address']['province'])) {
            return $data;
        }

        $shippingController = $this->__getShippingController();

        $provinces = $shippingController->getProvinces();
        if (empty($provinces) && !isset($provinces[$data['address']['province']])) {
            return $data;
        }

        $areas   = array();
        $areas[] = $provinces[$data['address']['province']]->getTitle();

        if (isset($data['address']['district'])) {
            $districts = $shippingController->getAreas($data['address']['province'], 'district');
            if (!empty($districts) && isset($districts[$data['address']['district']])) {
                $areas[] = $districts[$data['address']['district']]->getTitle();
            }
        }

        if (isset($data['ward'])) {
            $wards = $shippingController->getAreas($data['address']['district'], 'ward');
            if (!empty($wards) && isset($wards[$data['address']['ward']])) {
                $areas[] = $wards[$data['address']['ward']]->getTitle();
            }
        }

        $areas[] = $data['address'];
        krsort($areas);
        $data['address'] = VSString::implode(", ", $areas);

        return $data;
    }

    /**
     * Build order code.
     * @param  array  $data - Order data to build code.
     * @return string       - Built code.
     */
    private function __buildCode($data = array())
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

        $lastArea = $this->__getLastArea($data['address']);
        if ($lastArea instanceof VSCategoryEntity) {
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
    private function __validateOrderAreas($data = array(), $type = "")
    {
        if (empty($type)) {
            $type = "user";
        }

        $typeText = $this->lang->t('order_validate_type_' . $type, "đặt hàng");

        $errors = array();
        if (empty($data['address']['province'])) {
            $errors[] = sprintf($this->lang->t('order_empty_' . $type . '_province', 'Bạn chưa chọn Tỉnh thành cho thông tin %s'), $typeText);
        }
        if (empty($data['address']['district'])) {
            $errors[] = sprintf($this->lang->t('order_empty_' . $type . '_district', 'Bạn chưa chọn Quận/Huyện cho thông tin %s'), $typeText);
        }
        if (empty($data['address']['ward'])) {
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
        $errors = [];
        $valid  = [
            'name'  => 'required',
            'email' => 'required|valid_email',
        ];
ddd($data);
        // Validate user input info
        $userInfo = array();
        if (VSSetting::s('order_check_area', 1)) {
            // If user input info then validate
            if (isset($data['user']['input_address'])
                && ($data['user']['input_address']['province']
                    || $data['user']['input_address']['district']
                    || $data['user']['input_address']['ward'])) {
                $errors = $this->__validateOrderAreas($data['user']);
            }
        }

        // Auto fill user data if user is logged in
        if ($user instanceof VSUserEntity) {
            if (empty($userInfo['name'])) {
                $userInfo['name'] = trim($user->name());
            }

            if (empty($userInfo['phone'])) {
                $userInfo['phone'] = $user->getPhone();
            }

            if (empty($userInfo['email'])) {
                $userInfo['email'] = $user->getEmail();
            }

            if (empty($userInfo['address'])) {
                $userInfo['fulladdress'] = $user->getAddress();
            }

            if (empty($userInfo['province'])) {
                $userInfo['province'] = $user->getProvince();
            }

            if (empty($userInfo['district'])) {
                $userInfo['district'] = $user->getDistrict();
            }

            if (empty($userInfo['ward'])) {
                $userInfo['ward'] = $user->getWard();
            }

            $data['user_id'] = $user->getId();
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
        elseif (!VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('error_wrong_captcha', "Mã bảo mật bạn nhập không đúng");
        }

        // Validate receiver input info
        if (isset($data['receiver'])) {
            if (VSSetting::s('order_check_area', 1)) {
                $errors = VSArray::merge($errors, $this->__validateOrderAreas($data['receiver']));
            }

            $valid['receiver_name']    = 'required';
            $valid['receiver_email']   = 'required|valid_email';
            $valid['receiver_phone']   = 'required';
            $valid['receiver_address'] = 'required';
        }

        // Validate billing input info
        if (isset($data['billing'])) {
            if (VSSetting::s('order_check_area', 1)) {
                $errors = VSArray::merge($errors, $this->__validateOrderAreas($data['receiver']));
            }

            $valid['billing_name']    = 'required';
            $valid['billing_email']   = 'required|valid_email';
            $valid['billing_phone']   = 'required';
            $valid['billing_address'] = 'required';
        }

        // Compile user info
        if (empty($errors)) {
            if (!isset($data['user'])) {
                $userInfo = $this->__buildFullAddress($userInfo);
            } else {
                $userInfo = $this->__buildFullAddress($data['user']);
            }

        }

        // Compile receiver info
        if (!empty($data['receiver_info'])) {
            $receiver = $this->__buildFullAddress($data['receiver']);
        } else {
            $receiver = $userInfo;
        }

        // Compile billing info
        if (!empty($data['billing_info'])) {
            $billing = $this->__buildFullAddress($data['billing']);
        } else {
            $billing = $userInfo;
        }

        $userInfo = VSArray::trim($userInfo);
        $receiver = VSArray::trim($receiver);
        $billing  = VSArray::trim($billing);

        $data += $this->__compileInfo("", $userInfo);
        $data += $this->__compileInfo("billing_", $billing);
        $data += $this->__compileInfo("receiver_", $receiver);

        if (!empty($data['need_invoice'])) {
            $data += $this->__compileInfo("company_", $data['company']);
            $valid += array(
                'company_name'     => 'required',
                'company_address'  => 'required',
                'company_tax_code' => 'required',
            );
        }

        $postData = $data;
        $data     = $this->validate->run($data, $valid);
        $errors   = VSArray::merge($errors, $this->validate->getErrors($this));

        $userData = array();
        if (!empty($data['update_address']) && $user instanceof VSUserEntity) {
            $userData = array(
                'phone'   => $userInfo['phone'],
                'email'   => $userInfo['email'],
                'address' => $userInfo['address'],
            );
            // For version 1.1
            if (!isset($data['first_name']) && !isset($data['last_name'])) {
                $userData['first_name'] = VSString::getLast($userInfo['name'], " ");
                $userData['last_name']  = VSString::removeLast($userInfo['name'], " ");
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
            $receiver['address'] = "";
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

                $totalCartDiscount = 0;
                if (VSModule::checkInstall('Promotion')) {
                    $promotionHandler  = VSPromotionHandler::getInstance();
                    $totalCartDiscount = $promotionHandler->totalDiscount() + $usedCoinValue;

                    if ($promotionHandler->getInputCouponCode()) {
                        if ($promotionHandler->getInputCouponCode()->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
                            $totalCartDiscount = (($cart->total() - $totalCartDiscount) * $promotionHandler->getInputCouponCode()->getValue() / 100);
                        }
                    }
                }

                $data['total'] = $cart->total() - $totalCartDiscount;

                if (empty($data['receiver'])) {
                    $data['receiver'] = $this->request->post('receiver');
                }

                $data['token'] = VSCookie::system();

                $this->model->start();
                $orderId = $this->model->add($data);
                $this->model->end();

                $order = $this->model->getItem($orderId);

                // $this->modelCart->clear();
                VSRedirect::to('order/payment');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $captchaImg = "";
            if ($user === false) {
                $captchaImg = VSCaptcha::create()->imageURL();
            }

            $vars = array(
                'cart'     => $cart,
                'captcha'  => $captchaImg,
                'postData' => $postData,
            );

            VSEvent::trigger('order/receiver/postinfo');

            VSAlert::setError($errors);
            $this->view->render('Order/info', $vars);
        }
    }

    private function __compileInfo($prefix, $data)
    {
        $result = array();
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
            $items = $this->modelItem->getByOrderId($order->getId());
            $cart  = $this->__loadCart($user);

            $modelSubItem = VSModel::load($this->model, 'SubItem');
            $modelSubItem->loadSubItems($items);
            $order->addItems($items);

            // Calculate shipping fee
            $shippingController = $this->__getShippingController();
            $shippingData       = array(
                'wardId'     => $order->getReceiverWard(),
                'districtId' => $order->getReceiverDistrict(),
                'provinceId' => $order->getReceiverProvince(),
                'amount'     => $order->getTotal(),
            );
            $shippingFee = $shippingController->calculate($shippingData);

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
            // if (VSModule::checkInstall('Promotion')) {
            //     $modelPromotion = VSModel::load("Promotion");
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

            $vars = array(
                'cart'        => $cart,
                'order'       => $order,
                'shippingFee' => $shippingFee,
            );
            $totalCartDiscount = 0;

            if (VSModule::checkInstall('Promotion')) {
                $promotionHandler  = VSPromotionHandler::getInstance();
                $totalCartDiscount = $promotionHandler->totalDiscount() + $usedCoinValue;

                if ($promotionHandler->getInputCouponCode()) {
                    if ($promotionHandler->getInputCouponCode()->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
                        $discountByMultiCode = (($cart->total() - $totalCartDiscount) * $promotionHandler->getInputCouponCode()->getValue() / 100);
                    }
                }

                $vars['promotionHandler'] = $promotionHandler;
            }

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
            // Payment gateway
            $gatewayName = $this->request->vs(2);
            $gateway     = $this->__getGateway($gatewayName);
            $order       = $gateway->finalize($this);

            $items        = $this->modelItem->getByOrderId($order->getId());
            $modelSubItem = VSModel::load($this->model, 'SubItem');
            $modelSubItem->loadSubItems($items);
            $order->addItems($items);

            // Adding promotion logs
            $cart = $this->modelCart->get();
            VSEvent::trigger('order/paymentreturn', $user, $order, $cart);

            // Clearing cart
            $this->modelCart->clear();

            // Update shipping fee & create order shipping service
            if (VSSetting::s('order_shipping_tracking', 0)) {
                $shippingController = $this->__getShippingController();
                $shippingFee        = $shippingController->create($order);
                $this->model->edit($order->getId(), array(
                    'shipping_fee'  => $shippingFee,
                    'tracking_code' => $order->getTrackingCode(),
                ));

                $order->setShippingFee($shippingFee);
            }

            if ($order->getStatus() == VSOrderStatus::PENDING_PAID) {
                VSAlert::setSuccess($this->lang->t('order_paid_success', "Bạn đã hoàn tất việc đặt hàng và thanh toán thành công. Chúng tôi sẽ xử lý đơn hàng và phản hồi trong thời gian sớm nhất."));
            } else {
                VSAlert::setSuccess($this->lang->t('order_unpaid_success', "Bạn đã hoàn tất việc đặt hàng và đang chờ hoàn tất xử lý thanh toán. Chúng tôi sẽ xử lý đơn hàng và phản hồi trong thời gian sớm nhất."));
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
                $lastArea = $this->__getLastArea($order->getReceiverAddress());

                $areaEmail = VSSetting::s('order_default_area_email', 'tuananh@vietsol.net');
                if ($lastArea instanceof VSCategoryEntity) {
                    // Send mail with specific area
                    $areaEmail = VSSetting::s('order_area_email_' . $lastArea->getId(), 'tuananh@vietsol.net');
                }

                $mail->addTo($areaEmail, 'Sapa Kitchen');
            }

            $subject = VSSetting::s('order_email_title', 'Thông tin đặt hàng') . ": " . $order->getCode();
            $mail->setSubject($subject);
            $mail->setMessage($message);
            $mail->send();

        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('order/return', array(
            'order'            => $order,
            'userLoggedIn'     => $user,
            'cart'             => $cart,
            'promotionHandler' => VSModule::checkInstall('Promotion') ? VSPromotionHandler::getInstance() : '',
        ));
    }

    /**
     * Get last area object from address.
     * @param  string $address - Address to get last area.
     * @return VSCategoryEntity
     */
    private function __getLastArea($address = "")
    {
        $lastAreaName = trim(VSString::getLast($address, ","));
        // Get root
        $root  = $this->modelCategory->getModuleRoot('location');
        $areas = $this->modelCategory->search($lastAreaName, array(), array(
            'left >'  => $root->getLeft(),
            'right <' => $root->getRight(),
        ));

        $lastArea = null;
        $area     = current($areas);
        if (!empty($areas) || $area->getParentId() != $root->getId()) {
            $paths = $this->modelCategory->getPath($area->getId());
            $paths = array_reverse($paths);
            foreach ($paths as $item) {
                if ($item->getId() == $area->getId()
                    || $item->getId() == $root->getId()) {
                    continue;
                }

                $lastArea = $item;
            }
        }

        return $lastArea;
    }
    /**
     * Get payment getway.
     * @param  string $gatewayName - Gateway name.
     * @return VSPaymentGateway
     */
    private function __getGateway($gatewayName = "")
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
        $gateway = new $gatewayClassName;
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

        try {
            // Payment gateway
            $gatewayName = $this->request->post('gateway');

            $gateway = $this->__getGateway($gatewayName);
            $gateway->process($this);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to("order/payment");
        }
    }
}
