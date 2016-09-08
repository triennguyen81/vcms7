<?php
/**
 * Class VSUserPublicController
 */

class VSUserPublicController extends VSControllerPublic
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

        $this->view->setTitleTag($this->lang->t('user_account_management', 'Quản lý tài khoản thành viên'));
    }

    private function __checkLogin()
    {
        if (!$user = $this->model->getLoggedIn()) {
            VSRedirect::to('/');
        }

        return $user;
    }

    public function index()
    {
        $userLoggedIn   = $this->__checkLogin();
        $orderModel    = VSModel::getInstance()->load('Order');
        $listOrdersNew = array();

        if (VSModule::checkInstall('product')) {
            $listOrdersNew = $orderModel->getByUser('Product', $userLoggedIn->getId(), VSOrderModel::STATUS_NEW);
        }

        $this->view->make(array(
            'listOrdersNew' => $listOrdersNew,
        ));
    }

    public function login()
    {
        $this->view->make();
    }

    public function register()
    {
        $this->view->make();
    }

    public function postRegister()
    {
        $postData = $this->request->post();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            if ($postData['day'] < 10) {
                $postData['day'] = "0{$postData['day']}";
            }

            if ($postData['month'] < 10) {
                $postData['month'] = "0{$postData['month']}";
            }

            $postData['birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        // Set to female
        if($postData['gender'] != 1) $postData['gender'] = 2;

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
        ));

        $postData = $this->validate->run($postData,
            array(
                'name'             => 'required',
                'email'            => 'required|valid_email',
                'password'         => 'required|min_len,6',
                'confirm_password' => 'required|min_len,6',
                'birthday'         => 'date',
            )
        );

        $listErrors = $this->validate->getErrors($this);

        if ($this->request->post('password') != $this->request->post('confirm_password')) {
            $listErrors[] = $this->lang->t('user_register_error_confirm_password', 'Mật khẩu nhập lại không khớp.');
        } else {
            $postData['password'] = VSPassword::hash($postData['password']);
        }

        if ($this->model->checkExistEmail($this->request->post('email'))) {
            $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($listErrors)) {
            $this->setErrors($listErrors);
            VSSession::set('user_register_data', $this->request->post());
            VSSession::set('user_register_error', true);
            VSRedirect::to(VSRequest::referrer());
        }

        // For version 1.1
        if(!isset($postData['first_name']) && !isset($postData['last_name'])) {
            $postData['first_name'] = VSString::getLast($postData['name']," ");
            $postData['last_name'] = VSString::getLast($postData['name']," ");
        }

        foreach ($postData as $k => $v) {
            $data[$this->model->getFieldPrefix() . $k] = $v;
        }

        try {
            $userId = $this->model->add($data);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSSession::set('user_register_data', $this->request->post());
            VSSession::set('user_register_error', true);
            VSRedirect::to(VSRequest::referrer());
        }

        try {
            $user = $this->model->getItem($userId);
            $this->model->createLoggedInSession($user->getId());
        } catch (VSException $e) {
            $this->setErrors('Tự động đăng nhập sau khi đăng ký thất bại, email đã đăng ký: ' . $this->request->post('email'));
            VSSession::set('user_register_error', true);
            VSRedirect::to(VSRequest::referrer());
        }

        $this->setMessage($this->lang->t('user_register_success', 'Đăng ký tài khoản thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::referrer());
    }

    public function postLogin()
    {
        $postData = $this->validate->run($this->request->post(),
            array(
                'email'    => 'required|valid_email',
                'password' => 'required|min_len,6',
            )
        );

        $listErrors = $this->validate->getErrors($this);

        if ($postData !== false) {
            $user = $this->model->getByEmail($this->request->post('email'));

            if (empty($user)) {
                $listErrors[] = $this->lang->t('user_login_error_email_not_exist', 'Chưa có thành viên nào được đăng ký bằng email này.');
            } elseif (!$user->getStatus()) {
                $listErrors[] = $this->lang->t('user_login_account_disable', 'Tài khoản của bạn đang bị vô hiệu hóa, vui lòng liên hệ với quản trị website để kích hoạt lại.');
            } elseif (!VSPassword::verify($postData['password'], $user->getPassword())) {
                $listErrors[] = $this->lang->t('user_login_wrong_password', 'Mật khẩu không đúng. Vui lòng thử lại!');
            }
        }

        if (!empty($listErrors)) {
            VSSession::set('error_login_messages', $listErrors);
            VSSession::set('post_data', $this->request->post());
            VSRedirect::to(VSRequest::referrer());
        }

        $this->model->createLoggedInSession($user->getId());
        $this->setMessage($this->lang->t('user_login_success', 'Đăng nhập thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::referrer());
    }

    /**
     * Google login callbck action.
     */
    public function gLogin() {
        $google = VSGoogle::getInstance();

        try {
            $profile = $google->loginCallback()->getProfile();

            // Check if user's email already existed
            if(empty($this->model->checkExistEmail($profile['email']))) {
                // Unidentified gender
                $gender = 3;

                $data = array(
                    'users_email'         => $profile['email'],
                    'users_first_name'    => $profile['given_name'],
                    'users_last_name'     => $profile['family_name'],
                    'users_gender'        => $gender
                );
                $userId = $this->model->add($data);
            }
            else {
                $user = $this->model->getByEmail($profile['email']);
                $userId = $user->getId();
            }

            $this->model->createLoggedInSession($userId);
            VSRedirect::to($google->getCalledPath());
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to($fb->getCalledPath());
        }
    }

    /**
     * Facebook login callback action.
     */
    public function fbLogin() {
        $fb = VSFacebook::getInstance();

        try {
            // Check login callback & get facebook public profile
            $profile = $fb->loginCallback()->getProfile('email,first_name,last_name,gender');

            // Checking if user's email already existed
            if(empty($this->model->checkExistEmail($profile['email']))) {
                // Creating new user
                $gender = 1;
                if($profile['gender'] == 'female') $gender = 2;
                else $gender = 3;

                $data = array(
                    'users_email'         => $profile['email'],
                    'users_first_name'    => $profile['first_name'],
                    'users_last_name'     => $profile['last_name'],
                    'users_gender'        => $gender
                );

                $userId = $this->model->add($data);
            }
            else {
                $user = $this->model->getByEmail($profile['email']);
                $userId = $user->getId();
            }

            $this->model->createLoggedInSession($userId);
            VSRedirect::to($fb->getCalledPath());
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to($fb->getCalledPath());
        }
    }

    public function loginGoogle()
    {

        $url = "https://accounts.google.com/o/oauth2/auth";

        $params = array(
            "response_type" => "code",
            "client_id"     => "796179241712-s92vvghkqcoprsfuj2u45846v1v7ooil.apps.googleusercontent.com",
            "redirect_uri"  => VSUrl::base() . "user/loginGoogleaccess", //link redirect in google app
            "scope"         => "https://www.googleapis.com/auth/userinfo.profile https://www.googleapis.com/auth/userinfo.email",
        );

        $request_to = $url . '?' . http_build_query($params);
        header("Location: " . $request_to);

    }

    public function loginGoogleaccess()
    {
        $code          = $_GET['code'];
        $client_id     = '796179241712-s92vvghkqcoprsfuj2u45846v1v7ooil.apps.googleusercontent.com';
        $client_secret = urlencode('DDyuS0irJsh1nB6xAfk5TvbV');
        $redirect_uri  = urlencode(VSUrl::base() . "user/loginGoogleaccess");
        $grant_type    = 'authorization_code';

        $post_string = "code=$code&client_id={$client_id}&client_secret={$client_secret}&redirect_uri={$redirect_uri}&grant_type={$grant_type}";

        $ch = curl_init();
        // Get access token
        curl_setopt($ch, CURLOPT_URL, 'https://accounts.google.com/o/oauth2/token');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $result       = curl_exec($ch);
        $errmsg       = curl_error($ch);
        $aResponse    = json_decode($result, true);
        $access_token = $aResponse['access_token'];
        // Get userinfo
        $userinfo = "https://www.googleapis.com/oauth2/v1/userinfo?access_token=$access_token";
        $ch       = curl_init();
        curl_setopt($ch, CURLOPT_URL, $userinfo);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        $user     = json_decode($response);
        $name     = $user->name;
        $username = $user->email;
        $postData =
        array(
            'name'             => $name,
            'email'            => $username,
            'password'         => VSPassword::hash($user->id),
            'confirm_password' => VSPassword::hash($user->id),
        );
        foreach ($postData as $k => $v) {
            $data[$this->model->getFieldPrefix() . $k] = $v;
        }

        $user = $this->model->getByEmail($username);
        if ($user) {
            $this->model->createLoggedInSession($user->getId());
            VSRedirect::to();
        }
        $userId = $this->model->add($data);
        $user   = $this->model->getItem($userId);
        $this->model->createLoggedInSession($user->getId());
        VSRedirect::to();

    }

    public function postAccount()
    {
        $this->__checkLogin();

        $postData    = $this->request->post();
        $userLoggedIn = $this->model->getLoggedIn();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            if ($postData['day'] < 10) {
                $postData['day'] = "0{$postData['day']}";
            }

            if ($postData['month'] < 10) {
                $postData['month'] = "0{$postData['month']}";
            }

            $postData['birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
        ));

        $condValid = array(
            'name'     => 'required',
            'email'    => 'required|valid_email',
            'birthday' => 'date',
        );

        if (!empty($postData['password'])) {
            $condValid['password']         = 'min_len,6';
            $condValid['confirm_password'] = 'min_len,6';
        }

        $postData   = $this->validate->run($postData, $condValid);
        $listErrors = $this->validate->getErrors($this);

        if (VSRequest::post('password') != VSRequest::post('confirm_password')) {
            $listErrors[] = $this->lang->t('user_register_error_confirm_password', 'Mật khẩu nhập lại không khớp.');
        } elseif (!empty(VSRequest::post('password'))) {
            $postData['password'] = VSPassword::hash($postData['password']);
        }

        if ($userLoggedIn->getEmail() != VSRequest::post('email') && $this->model->checkExistEmail(VSRequest::post('email'), $userLoggedIn->getEmail())) {
            $listErrors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($listErrors)) {
            $this->setErrors($listErrors);
            $this->view->render('User/account');
            return;
        }

        if (empty($postData['password'])) {
            unset($postData['password']);
        }

        foreach ($postData as $k => $v) {
            $data[$this->model->getFieldPrefix() . $k] = $v;
        }

        try {
            $userId = $this->model->edit($userLoggedIn->getId(), $data);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('User/account');
            return;
        }

        $this->setMessage($this->lang->t('user_update_account_success', 'Cập nhật thông tin tài khoản thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::vs(0) . SLASH . VSRequest::vs(1));
    }

    public function account()
    {
        $this->__checkLogin();
        $this->view->addNav($this->lang->t('user_account_management', 'Quản lý tài khoản thành viên'), VSRequest::vs(0));
        $this->view->make();
    }

    private function __orderDetail($orderId)
    {
        $userLoggedIn = $this->__checkLogin();
        $orderModel  = VSModel::getInstance()->load('Order');

        try {
            $order = $orderModel->getItem($orderId);
        } catch (VSException $e) {
            VSDebug::logError("Xem đơn hàng chi tiết #$orderId của thành viên {$userLoggedIn->getName()} lỗi: " . $e->message());
            VSRedirect::to(VSRequest::vs(0) . '/order');
        }

        $this->view->addNav($this->lang->t('user_account_management', 'Quản lý tài khoản thành viên'), VSRequest::vs(0));
        $this->view->addNav($this->lang->t('user_order_management', 'Quản lý đơn hàng'), VSRequest::vs(0) . '/order');
        $this->view->render('User/order_detail', array(
            'userOrder' => $order->addObjects($orderModel->getObjectById('Product', $orderId)),
        ));
    }

    public function order()
    {
        if (VSRequest::vs(2)) {
            $this->__orderDetail(intval(VSRequest::vs(2)));
            return;
        }

        $userLoggedIn = $this->__checkLogin();
        $orderModel  = VSModel::getInstance()->load('Order');
        $listOrders  = array();

        if (VSModule::checkInstall('product')) {
            $listOrders = $orderModel->getByUser('Product', $userLoggedIn->getId());
        }

        $this->view->addNav($this->lang->t('user_account_management', 'Quản lý tài khoản thành viên'), VSRequest::vs(0));
        $this->view->make(array(
            'listOrders' => $listOrders,
        ));
    }

    public function object()
    {
        $userLoggedIn = $this->__checkLogin();
        $object      = VSRequest::vs(2);
        $moduleName  = VSModule::parse($object);
        $listObjects = $listObjectFiles = array();

        if (VSModule::checkInstall('product')) {
            $productModel    = VSModel::getInstance()->load('Product');
            $listObjects     = $productModel->getByObject($this, $userLoggedIn->getId());
            $listObjectFiles = VSFile::getInstance()->getRepresentative('Product', array_keys($listObjects));
        }

        $this->view->addNav($this->lang->t('user_account_management', 'Quản lý tài khoản thành viên'), VSRequest::vs(0));
        $this->view->make(array(
            'listObjects'     => $listObjects,
            'listObjectFiles' => $listObjectFiles,
        ));
    }

    public function objectDelete()
    {
        $userLoggedIn = $this->__checkLogin();
        $objectId    = intval(VSRequest::vs(2));
        $object      = array();

        if (VSModule::checkInstall('product')) {
            $productModel = VSModel::getInstance()->load('Product', '', '', false);

            try {
                $object = $productModel->getItem($objectId);
            } catch (VSException $e) {
                VSDebug::logError('Lỗi lấy thông tin sản phẩm: ' . $e->message());
                VSRedirect::to(VSRequest::vs(0) . '/object');
            }

            if ($productModel->deleteObject($this, $userLoggedIn->getId(), array($objectId))) {
                $this->setMessage($this->lang->t('product_delete_like_success', 'Xóa sản phẩm yêu thích thành công.'));
            } else {
                $this->setErrors($this->lang->t('product_delete_like_fail', 'Xóa sản phẩm yêu thích thất bại.'));
            }

            VSRedirect::to(VSRequest::vs(0) . '/object');
        }
    }

    public function orderCancel()
    {
        $userLoggedIn = $this->__checkLogin();
        $orderId     = intval(VSRequest::vs(2));
        $orderModel  = VSModel::getInstance()->load('Order');

        if ($orderModel->cancel($orderId)) {
            $this->setMessage($this->lang->t('order_cancel_success', 'Hủy đơn hàng thành công.'));
        } else {
            $this->setErrors($this->lang->t('order_cancel_fail', 'Hủy đơn hàng thất bại.'));
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function logout()
    {
        $this->model->removeLoggedIn();
        VSRedirect::to(VSRequest::referrer());
    }
}
