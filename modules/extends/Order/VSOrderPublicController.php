<?php
/**
 * Class VSOrderPublicController
 */

class VSOrderPublicController extends VSControllerPublic
{
    private static $__instance = null;
    const ORDER_IMGS_PATH      = VS_UPLOAD_PATH . 'orders' . DS;
    const ORDER_IMGS_URL       = VS_UPLOAD_URL . 'orders' . SLASH;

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
        VSDir::make(self::ORDER_IMGS_PATH);

        $this->model        = VSModel::getInstance()->load($this);
        $this->modelProduct = VSModel::getInstance()->load('Product');
        $this->modelCategory = VSModel::getInstance()->load('category');
        $this->captcha      = VSCaptcha::getInstance();
        $this->modelCart    =VSModel::getInstance()->load('cart');
        $this->modelUser     = VSModel::getInstance()->load('User');
    }

    public function captcha()
    {
        $this->captcha = VSCaptcha::getInstance();

        $captcha = $this->captcha->createCaptcha();
        VSSession::set('captcha_order', $captcha);

        echo "<img src='" . $captcha['image_src'] . "'/>";
    }

    public function index()
    {
        $cart = $this->modelCart->get();        
        if (empty($cart->items())) {
            VSRedirect::to('cart');
        }
        if($this->modelUser->getLoggedIn())
            VSRedirect::to(VSRequest::vs(0) . '/info');

        $listProduct     = $this->modelProduct->getByIds(array_keys($cart));
        $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
        $cartTotalPrice  = 0;

        foreach ($cart as $productId => $productAmount) {
            $cartTotalPrice += ($listProduct[$productId]->getPrice() * $productAmount);
        }

        $captcha = $this->captcha->createCaptcha();
        VSSession::set('captcha_order', $captcha);

        $this->view->make(array(
            'cart'            => $cart,
            'cartTotalPrice'  => $cartTotalPrice,
            'listProduct'     => $listProduct,
            'listProductImgs' => $listProductImgs,
            'captchaOrder'    => $captcha['image_src'],
        ));
    }

    public function postInfo()
    {
        $cart            = $this->modelCart->get();
        $user            =$this->modelUser->getLoggedIn();
        $listProduct     = $this->modelProduct->getByIds(array_keys($cart->items()));
        $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
        $cartTotalPrice  = 0;
        $listObjects     = array();
        foreach ($cart->items() as $productId => $product) {
            $price=0;
            if($listProduct[$productId]->getSpecialPrice()){
                $price=$listProduct[$productId]->getSpecialPrice();
                $cartTotalPrice += ($listProduct[$productId]->getSpecialPrice() * $product.quantity);
            }else{
                $price=$listProduct[$productId]->getPrice();
                $cartTotalPrice += ($listProduct[$productId]->getPrice() * $product->quantity());
            }
            $productImg = $listProductImgs[$productId]->getPath();
            $orderImg   = self::ORDER_IMGS_PATH . time() . '-' . VSString::getLast($productImg, DS);

            if (!copy($productImg, $orderImg)) {
                VSDebug::logError("Lỗi copy file [$productImg] của sản phẩm [{$listProduct[$productId]->getName()}] khi lưu đơn hàng.");
                $this->setErrors($this->lang->t('order_add_fail', 'Lưu đơn hàng thất bại.'));
                VSRedirect::to(VSRequest::vs(0));
            }

            $listObjects[] = array(
                'object_type' => 'Product',
                'item_id'     => $productId,
                'title'       => $listProduct[$productId]->getTitle(),
                'description' => $listProduct[$productId]->getSku(),
                'image'       => './' . str_replace(DS, SLASH, str_replace(VS_ROOT_PATH, '', $orderImg)),
                'price'       => $price,
                'amount'      => $product->quantity(),
            );
        }

        $data=VSRequest::post();  
        if($data['address_receive']){
            $receiver=$data['receive'];
            if($receiver['city']==0 || $receiver['district']==0 || $receiver['town']==0){
               $receiver['receiver_address']= $receiver['receiver_address'];
               return;
            }
            $receiver['receiver_address']=$receiver['receiver_address']. ', ' . $this->modelCategory->getItem($receiver['town'])->getTitle()
                                            .', '.$this->modelCategory->getItem($receiver['district'])->getTitle()
                                            .', '.$this->modelCategory->getItem($receiver['city'])->getTitle();
        }else{

            $receiver['receiver_name']=$data['user']['name'];
            $receiver['receiver_email']=$data['user']['email'];
            $receiver['receiver_phone']=$data['user']['phone'];
            if($data['user']['city']==0 || $data['user']['district']==0 || $data['user']['town']==0){
               $receiver['receiver_address']=$data['user']['address'];
               return;
            }

            $receiver['receiver_address']=$data['user']['address']. ', ' . $this->modelCategory->getItem($data['user']['town'])->getTitle()
                                            .', '.$this->modelCategory->getItem($data['user']['district'])->getTitle()
                                            .', '.$this->modelCategory->getItem($data['user']['city'])->getTitle();
            
        }
        $postData = $this->validate->run($receiver,
            array(
                'receiver_name'    => 'required',
                'receiver_email'   => 'required|valid_email',
                'receiver_phone'   => 'required',
                'receiver_address' => 'required',
                // 'captcha'          => 'required',
            )
        );

        $listErrors = $this->validate->getErrors($this);

        // if ($captcha['code'] != VSRequest::post('captcha')) {
        //     $listErrors[] = $this->lang->t('captcha_invalid', 'Mã chống spam không đúng.');
        // }

        // $captcha = $this->captcha->createCaptcha();
        if (empty($listErrors)) {
            $data = array();
            foreach ($postData as $k => $v) {
                $data[$this->model->getFieldPrefix() . $k] = $v;
            }            
            VSSession::set('data_order', $data);
            VSSession::set('data_order_objects', $listObjects);
            VSSession::set('cartTotalPrice', $cartTotalPrice);
            VSRedirect::to('Order/payment');
        }

        if (!empty($listErrors)) {
            // VSSession::set('captcha_order', $captcha);

            $this->view->render('Order/info', array(
                'cart'            => $cart,
                'cartTotalPrice'  => $cartTotalPrice,
                'listProduct'     => $listProduct,
                'listProductImgs' => $listProductImgs,
                'captchaOrder'    => $captcha['image_src'],
                'errorMsgs'       => $listErrors,
            ));
        }
    }

    public function info(){
        $user=$this->modelUser->getLoggedIn();
        if(empty($user))
            VSRedirect::to(VSRequest::vs(0));
        $cart= $this->modelCart->get();
        if(empty($cart->items()))
            VSRedirect::to(VSRequest::vs(0));
        $location=$this->modelCategory->getModuleCategories('location', false);
        array_shift($location);
        $this->view->make(array(
           'location' =>$location
        ));
    } 
    public function payment(){
        $user=$this->modelUser->getLoggedIn();
        if(empty($user))
            VSRedirect::to(VSRequest::vs(0));
        $cart= $this->modelCart->get();
        if(empty($cart->items()))
            VSRedirect::to(VSRequest::vs(0));
        $info=VSSession::get('data_order');
        
        $this->view->make(array(
            'infoOder' =>$info
        ));
    }
    public function loadFormIntl(){
        $this->view->render('Order/form-onepay-intl',array(
            
        ));
    }
    public function postPayment(){
        $data= VSSession::get('data_order');
        $listObjects= VSSession::get('data_order_objects');
        $cart            = $this->modelCart->get();
        $listProduct     = $this->modelProduct->getByIds(array_keys($cart->items()));
        $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));

        $result=false;
        // $gatewayName = $this->request->post('gateway');
        // $file = __DIR__."/Gateway/".ucfirst($gatewayName)."/VS".ucfirst($gatewayName).PHP_EXT;
        // if(!VSFile::exists($file)) {
        //     $listErrors[] = $this->lang->t('order_getway_not_found', 'Cổng thanh toán không hỗ trợ');
        //     VSRedirect::to('Order/payment');
        // }
        // require_once $file;
        // $class='VS' . ucfirst($gatewayName);
        // $gateway = new $class;
        // if($this->request->post('method')=='visa'){            
        //     $result=$gateway->postIntl();
        // }

       if($result){
            try {
                $this->model->add($data, $listObjects, VSSetting::s('currency_main', 'VND'));
                $mail = VSMail::getInstance();
                $mail->setTo($postData['receiver_email'], $postData['receiver_name']);
                $mail->setTo(VSSetting::s('order_admin_email', 'tung.lct@vietsol.net'), VSSetting::s('order_admin_name', 'Ban quản lý Đơn hàng'));
                $mail->setSubject(VSSetting::s('order_email_confirm', 'Thông tin xác nhận đơn đặt hàng'));
                $mail->setMessage($this->view->render('Order/email', array(
                    'cart'            => $cart,
                    'data'            => $data,
                    'cartTotalPrice'  => VSSession::get('cartTotalPrice'),
                    'listProduct'     => $listProduct,
                    'listProductImgs' => $listProductImgs,
                ), false));
                $mail->send();

                $this->setMessage($this->lang->t('order_add_success', 'Lưu đơn hàng thành công.'));
                $this->modelCart->clear();
                $this->view->render('Order/success', array(
                    
                ));
            } catch (Exception $e) {
                $listErrors[] = $this->lang->t('order_add_fail', 'Lưu đơn hàng thất bại.');
                VSRedirect::to('Order/payment');
            }
        }
       
    }
}

