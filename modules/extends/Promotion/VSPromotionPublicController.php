<?php
/**
 * Class VSPromotionPublicController
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
        $this->model           = VSModel::load($this);
        $this->modelCouponCode = VSModel::load($this->model, 'CouponCode/');
        $this->modelUser       = VSModel::load('User');
        $this->modelCategory   = VSModel::load('Category');
        $this->modelProduct    = VSModel::load('Product');
    }

    public function removeOnepay() {
        VSPromotionHandler::getInstance()->clearOnepay();
        VSAlert::setSuccess(
            $this->lang->t('promotion_clear_onepay_success', 'Khuyến mãi Onepay đã được bỏ áp dụng cho đơn hàng của bạn')
        );
        VSRedirect::to($this->request->referrer());
    }

    public function applyOnepay() {
        $promotionId = $this->request->vs(2);

        try {
            VSPromotionHandler::getInstance()->applyOnepay($promotionId);
            VSAlert::setSuccess(
                $this->lang->t('promotion_apply_onepay_success', 'Giỏ hàng của bạn áp dụng chương trình khuyến mãi Onepay thành công')
            );
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }
        catch(VSInvalidOnepayException $e) {
            VSAlert::setError($e->message());
        }


        VSRedirect::to($this->request->referrer());
    }

    /**
     * Action process coupon code using.
     */
    public function postUseCouponCode()
    {
        $code = $this->request->post('coupon_code');

        try {
            $couponCode = VSPromotionHandler::getInstance()->applyCouponCode($code);

            VSAlert::setSuccess(sprintf($this->lang->t('promotion_use_private_coupon_code', 'Bạn đã sử dụng mã %s cho giỏ hàng'), $couponCode->getCode()));
        } catch (VSUnauthenticatedUserException $e) {
            VSAlert::setError($e->message());
            VSSession::set('login_return', $this->request->referrer());
            VSRedirect::to('user/login');
        } catch (VSInvalidCouponCodeException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->referrer());
    }

    private function __checkLogin($return = '')
    {
        if (!($user = $this->modelUser->getLoggedIn())) {
            VSAlert::setError($this->lang->t('coin_require_login', 'Bạn cần phải đăng nhập để sử dụng chức năng mà bạn thao tác'));
            VSSession::set('login_return', $return);
            VSRedirect::to('user/login');
        }

        return $user;
    }

    public function account()
    {
        $user        = $this->__checkLogin('promotion/account');
        // $couponCodes = $this->modelCouponCode->getPrivateCodeByUser($user);

        $this->view->make(array(
            'user'        => $user,
            'couponCodes' => $couponCodes,
        ));
    }

    /**
     * List all products that have promotion.
     */
    public function index()
    {
        $promotions = $this->model->getAll(VSSetting::s('promotion_public_index_limit', 12));
        VSFileHandler::requestFeatured('Promotion', VSArray::keys($promotions));

        $this->view->setTitle($this->lang->t(VSRequest::vs(0) . '_public_title', 'Bài viết'));
        $this->view->setTitleTag($this->lang->t(VSRequest::vs(0) . '_public_title_tag', 'Bài viết'));
        $this->view->setMetaDescription($this->lang->t(VSRequest::vs(0) . '_public_meta_description', 'Bài viết'));
        $this->view->setMetaKeyword($this->lang->t(VSRequest::vs(0) . '_public_meta_keyword', 'bài viết, bai viet'));

        $this->view->render('Promotion/home', array(
            'promotions' => $promotions,
        ));
    }

    public function detail()
    {
        $id = intval($this->request->vs(2));

        try {
            // Getting item to view detail
            $promotion = $this->model->getItem($id);

            // Setting title & title tag
            $this->view->setTitle($promotion->getTitle());
            $this->view->setTitleTag($promotion->getTitleTag() ? $promotion->getTitleTag() : $promotion->getTitle());
            $this->view->setMetaDescription($promotion->getIntro());

            // Get product promotion
            $productImgs = [];
            $couponCodes = [];
            if ($promotion->getType() == VSPromotionType::COUPON_CODE) {
                $productIds = VSArray::keys($promotion->typeEntity()->products());
                VSFileHandler::requestFeatured('Promotion', $productIds);
                // Build coupon codes list
                foreach ($productIds as $productId) {
                    $promotion->couponCode()->addParent($promotion);
                    $couponCodes[$productId] = $promotion->couponCode();
                }
            }

            $this->view->make(array(
                'promotion'   => $promotion,
                'couponCodes' => $couponCodes,
            ));
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            VSRedirect::to('/');
        }
    }
}
