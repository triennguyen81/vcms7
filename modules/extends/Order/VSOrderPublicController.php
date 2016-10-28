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
        if($this->modelUser->getLoggedIn())
            VSRedirect::to(VSRequest::vs(0) . '/info');

        $cart = $this->modelCart->get();
        
        if (empty($cart)) {
            VSRedirect::to('/');
        }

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
        $cart            = VSCart::get();
        $listProduct     = $this->modelProduct->getByIds(array_keys($cart));
        $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
        $cartTotalPrice  = 0;
        $listObjects     = array();

        foreach ($cart as $productId => $productAmount) {
            $cartTotalPrice += ($listProduct[$productId]->getPrice() * $productAmount);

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
                'description' => $listProduct[$productId]->getIntro(),
                'image'       => './' . str_replace(DS, SLASH, str_replace(VS_ROOT_PATH, '', $orderImg)),
                'price'       => $listProduct[$productId]->getPrice(),
                'amount'      => $productAmount,
            );
        }

        $captcha  = VSSession::get('captcha_order');
        $postData = $this->validate->run(VSRequest::post(),
            array(
                'receiver_name'    => 'required',
                'receiver_email'   => 'required|valid_email',
                'receiver_phone'   => 'required',
                'receiver_address' => 'required',
                'captcha'          => 'required',
            )
        );

        $listErrors = $this->validate->getErrors($this);

        if ($captcha['code'] != VSRequest::post('captcha')) {
            $listErrors[] = $this->lang->t('captcha_invalid', 'Mã chống spam không đúng.');
        }

        $captcha = $this->captcha->createCaptcha();

        if (empty($listErrors)) {
            $data = array();
            foreach ($postData as $k => $v) {
                $data[$this->model->getFieldPrefix() . $k] = $v;
            }

            if ($this->model->add($data, $listObjects, VSSetting::s('currency_main', 'VND'))) {
                $mail = VSMail::getInstance();
                $mail->setTo($postData['receiver_email'], $postData['receiver_name']);
                $mail->setTo(VSSetting::s('order_admin_email', 'tung.lct@vietsol.net'), VSSetting::s('order_admin_name', 'Ban quản lý Đơn hàng'));
                $mail->setSubject(VSSetting::s('order_email_confirm', 'Thông tin xác nhận đơn đặt hàng'));
                $mail->setMessage($this->view->render('Order/email', array(
                    'cart'            => $cart,
                    'data'            => $postData,
                    'cartTotalPrice'  => $cartTotalPrice,
                    'listProduct'     => $listProduct,
                    'listProductImgs' => $listProductImgs,
                ), false));
                $mail->send();

                $this->setMessage($this->lang->t('order_add_success', 'Lưu đơn hàng thành công.'));
                VSCart::delete();
                VSRedirect::to('/');
            }

            $listErrors[] = $this->lang->t('order_add_fail', 'Lưu đơn hàng thất bại.');
        }

        if (!empty($listErrors)) {
            VSSession::set('captcha_order', $captcha);

            $this->view->render('Order/index', array(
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
        $location=$this->modelCategory->getModuleCategories('location', false);
        array_shift($location);
        $this->view->make(array(
           'location' =>$location
        ));
    }
}
