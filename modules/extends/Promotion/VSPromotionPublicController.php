<?php
/**
 * Class VSPromotionPublicController
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionPublicController extends VSControllerPublic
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
        $this->modelCouponCode = VSModel::getInstance()->load($this->model,'CouponCode/');
        $this->modelUser = VSModel::getInstance()->load("User");
        $this->modelCategory = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelProduct = VSModel::getInstance()->load('Product');
        $this->modelFile     = VSFile::getInstance();
    }

    public function postUse() {
        $code = $this->request->post('coupon_code');

        try {
            // Empty coupon code
            if (empty($code)) {
                throw new VSException("Bạn phải nhập vào mã khuyến mãi",'promotion_coupon_code_empty');
            }

            // Get coupon code
            $couponCode = $this->modelCouponCode->getByCode($code);
            // Coupon code does not exist
            if ($couponCode === false) {
                throw new VSException("Mã khuyến mãi bạn nhập vào không đúng",'promotion_coupon_code_wrong');
            }

            // Check if coupon code is for current user
            if($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
                // User must login to for once coupon code
                $user = $this->__checkLogin($this->request->referrer());

                if(!$couponCode->hasUser($user)) {
                    throw new VSException("Mã khuyến mãi mà bạn nhập không trùng khớp với mã mà bạn được cấp",'promotion_coupon_code_no_user');
                }
            }

            // Check valid time
            $promotion = $this->model->getItem($couponCode->getPromotionId());
            $isValid = $promotion->isValidNow();
            if($isValid !== true) {
                if($isValid == 1) {
                    throw new VSException(
                        "Chương trình khuyến mãi với mã bạn nhập vào chưa đến. Thời gian áp dụng khuyến mãi bắt đầu từ lúc %s.",
                        'promotion_not_come', $promotion->start()->format('d/m/Y H:i')
                    );
                }
                if($isValid == 2) {
                    throw new VSException(
                        "Chương trình khuyến mãi với mã bạn nhập vào đã hết hạn. Thời gian kết thúc chương trình từ lúc %s.",
                        'promotion_expired', $promotion->end()->format('d/m/Y H:i')
                    );
                }
            }


            $modelCart = VSModel::getInstance()->load("Cart");
            $cart = $modelCart->get();
            // Load products to cart
            $products = $this->modelProduct->getByIds($cart->productIds());
            $cart->addProducts($products);
            $cart->calculateTotal();

            $minValueText = number_format($promotion->getMinValue())." ".$this->lang->t('global_currency','VNĐ');
            if($cart->total() < $promotion->getMinValue()) {
                throw new VSException(
                    "Giá trị đơn hàng chưa đủ điều kiện áp dụng mã khuyến mãi %s. Để áp dụng mã này, đơn hàng của bạn phải có giá trị tối thiểu %s.",
                    'promotion_min_value_not_meet', $code, $minValueText
                );
            }

            if($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
                $this->modelCouponCode->loadProducts($couponCode);
                foreach($couponCode->products() as $productId => $product) {
                    $couponCode->addObjectId("Product",$productId);
                }
            }

            $cart->applyCouponCode($couponCode);
            $modelCart->save();

            $this->setMessage(sprintf($this->lang->t('promotion_use_once_time_coupon_code',"Bạn đã sử dụng mã 1 lần %s cho giỏ hàng"),$couponCode->getCode()));
            VSRedirect::to($this->request->referrer());
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to($this->request->referrer());
        }
    }

    private function __checkLogin($return = "") {
        if(!($user = $this->modelUser->getLoggedIn())) {
            $this->setErrors($this->lang->t('coin_require_login', "Bạn cần phải đăng nhập để sử dụng chức năng mà bạn thao tác"));
            VSSession::set('login_return', $return);
            VSRedirect::to('user/login');
        }

        return $user;
    }

    public function account() {
        $user = $this->__checkLogin("promotion/account");
        $couponCodes = $this->modelCouponCode->getPrivateCodeByUser($user);

        $this->view->make(array(
            'user' => $user,
            'couponCodes' => $couponCodes,
        ));
    }

    /**
     * List all products that have promotion.
     */
    public function index() {

        $promotions=$this->model->getAll();
        $promotionImgs = $this->modelFile->getRepresentative('promotion', array_keys($promotions));

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));

        $this->view->render('Promotion/home', array(
            "promotions"    => $promotions,
            "promotionImgs" => $promotionImgs,
        ));
    }

    public function detail(){
        $id = intval($this->request->vs(2));

        try {
            // Getting item to view detail
            $promotion            = $this->model->getItem($id);


            // Setting title & title tag
            $this->view->setTitle($promotion->getTitle());
            $this->view->setTitleTag($promotion->getTitleTag() ? $promotion->getTitleTag() : $promotion->getTitle());
            $this->view->setMetaDescription($promotion->getIntro());

            // Get product promotion
            $productImgs = array();
            $couponCodes = array();
            if($promotion->getType() == VSPromotionType::COUPON_CODE) {
                $productIds = VSArray::keys($promotion->couponCode()->products());
                $productImgs = $this->modelFile->getRepresentative("Product", $productIds);
                // Build coupon codes list
                foreach($productIds as $productId) {
                    $promotion->couponCode()->addParent($promotion);
                    $couponCodes[$productId] = $promotion->couponCode();
                }
            }
             $this->view->make(array(
                'promotion' => $promotion,
                'couponCodes' => $couponCodes,
                'productImgs' => $productImgs,
            ));
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to('/');
        }
    }
}
