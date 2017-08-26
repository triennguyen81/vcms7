<?php
/**
 * Class VSCoinPublicController
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCoinPublicController extends VSControllerPublic {
    private $__instance = null;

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

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelLog = VSModel::getInstance()->load($this->model,"CoinLog");
        $this->modelUser     = VSModel::getInstance()->load('User');
    }

    public function postUse() {
        $usingAmount = VSNumber::parseInt($this->request->post('coin'));

        try{
            // Check user login and get coin account
            $user = $this->__checkLogin(VSRequest::referrer());
            $coinAccount = $this->model->getByUser($user);

            if(false === $coinAccount) {
                throw new VSException("Bạn không có tài khoản điểm để sử dụng",'coin_use_no_account');
            }

            if($coinAccount->getStatus() == 0) {
                throw new VSException("Tài khoản điểm của bạn đang bị khoá, không thể sử dụng khi đặt hàng",'coin_use_account_disabled');
            }

            if($coinAccount->getAmount() < VSSetting::s('coin_min_to_use',0)) {
                throw new VSException("Bạn phải có ít nhất %s để sử dụng cho giỏ hàng",'coin_min_to_use',VSSetting::s('coin_min_to_use',0));
            }

            if($usingAmount > $coinAccount->getAmount()) {
                throw new VSException("Bạn đang sử dụng Sapa Xu quá giới hạn đang có!",'coin_over_use');
            }

            $modelCart = VSModel::getInstance()->load("Cart");
            $cart = $modelCart->get();
            $modelProduct = VSModel::getInstance()->load("Product");
            $products = $modelProduct->getByIds($cart->productIds());
            $modelUserGroupPrice = VSModel::getInstance()->load($modelProduct,"UserGroupPrice");
            $modelUserGroupPrice->loadForProducts($products);
            $cart->addProducts($products);
            $cart->calculateTotal();

            $modelPromotion = VSModel::getInstance()->load("Promotion");
            $modelPromotion->getActiveByProducts($products, VSDateTime::create()->toDateTimeString());

            $promotionHandler = VSPromotionHandler::getInstance();
            foreach($cart->items() as $item) {
                $promotionHandler->discountByQuantity($item);
                $promotionHandler->discountByCouponCode($item);
            }

            // Get coin using entity
            $modelCoinUsing = VSModel::getInstance()->load($this->model,"CoinUsing");
            $coinUsing = $modelCoinUsing->getByUserId($user->getId());
            $coinUsingAmount = 0;
            if(false !== $coinUsing) $coinUsingAmount = $coinUsing->getAmount();

            $finalTotal = $cart->total()-$promotionHandler->totalDiscount()-$coinUsingAmount*$coinAccount->coinToValue();
            $maxCoin = VSNumber::roundDown($finalTotal/$coinAccount->coinToValue());
            if($usingAmount > $maxCoin) {
                throw new VSException(
                    "Bạn chỉ được phép sử dụng tối đa %s cho giỏ hàng này",
                    'coin_cart_max_use', VSNumber::format($maxCoin));
            }

            // Initialize data
            $data = array(
                'user_id' => $user->getId(),
                'amount' => $usingAmount
            );

            $modelCoinUsing->add($data);
            // Update coin account
            $coinAccount->setAmount($coinAccount->getAmount()-$usingAmount);
            $data = $this->model->parseData($coinAccount);
            $this->model->edit($coinAccount->getId(),$data);
        } catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    private function __checkLogin($return = "") {
        if(!($user = $this->modelUser->getLoggedIn())) {
            VSAlert::setError($this->lang->t('coin_require_login', "Bạn cần phải đăng nhập để sử dụng chức năng mà bạn thao tác"));
            VSSession::set('login_return', $return);
            VSRedirect::to('user/login');
        }

        return $user;
    }

    public function history() {
        $user = $this->__checkLogin("coin/history");

        $filters   = array();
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

        $limit  = VSSetting::s("coin_history_pagesize", 25);
        $logs = $this->modelLog->getByUser($user,$filters,$limit);
        try{
            $account = $this->model->getByUser($user);
        }catch(VSException $e){
            $account=0;
        }


        $this->view->make(array(
            'user' => $user,
            'account' => $account,
            'logs' => $logs
        ));
    }

    /**
     * Coin account information.
     */
    public function account() {
        $user = $this->__checkLogin("coin/account");

        try {
            $account = $this->model->getByUser($user);
        }
        catch(VSException $e) {
            $account = $this->model->addAccount($user);
        }

        $this->view->make(array(
            'user' => $user,
            'account' => $account
        ));
    }
}
