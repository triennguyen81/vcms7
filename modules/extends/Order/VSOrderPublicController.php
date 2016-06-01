<?php
/**
 * Class VSOrderPublicController
 */

class VSOrderPublicController extends VSControllerPublic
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
        $this->captcha      = VSCaptcha::getInstance();
    }

    public function index()
    {
        $cart            = VSCart::get();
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

    public function postIndex()
    {
        $cart            = VSCart::get();
        $listProduct     = $this->modelProduct->getByIds(array_keys($cart));
        $listProductImgs = VSFile::getInstance()->getRepresentative('Product', array_keys($listProduct));
        $cartTotalPrice  = 0;
        $listObjects     = array();

        foreach ($cart as $productId => $productAmount) {
            $cartTotalPrice += ($listProduct[$productId]->getPrice() * $productAmount);
            $listObjects[] = array(
                'object_type' => 'Product',
                'item_id'     => $productId,
                'title'       => $listProduct[$productId]->getTitle(),
                'description' => $listProduct[$productId]->getIntro(),
                'image'       => VSImage::getInstance()->getOptimizeEncode($listProductImgs[$productId]->getPath()),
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

        if (empty($listErrors)) {
            $data = array();
            foreach ($postData as $k => $v) {
                $data[$this->model->getFieldPrefix() . $k] = $v;
            }

            if ($this->model->add($data, $listObjects, VSSetting::s('currency_main', 'VND'))) {
                $this->setMessage($this->lang->t('order_add_success', 'Lưu đơn hàng thành công.'));
                VSRedirect::to('/');
            }

            $listErrors[] = $this->lang->t('order_add_fail', 'Lưu đơn hàng thất bại.');
        }

        if (!empty($listErrors)) {
            $captcha = $this->captcha->createCaptcha();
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
}
