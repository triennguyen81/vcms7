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
            VSSession::set('error_register_messages', $listErrors);
            VSSession::set('post_data', $this->request->post());
            VSRedirect::to(VSRequest::referrer());
        }

        foreach ($postData as $k => $v) {
            $data[$this->model->getFieldPrefix() . $k] = $v;
        }

        try {
            $userId = $this->model->add($data);
        } catch (VSException $e) {
            VSSession::set('error_register_messages', $e->message());
            VSSession::set('post_data', $this->request->post());
            VSRedirect::to(VSRequest::referrer());
        }

        try {
            $user = $this->model->getItem($userId);
            $this->model->createLoginedSession($user->getId());
        } catch (VSException $e) {
            VSDebug::logError('Tự động đăng nhập sau khi đăng ký thất bại, email đã đăng ký: ' . $this->request->post('email'));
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

        $this->model->createLoginedSession($user->getId());
        $this->setMessage($this->lang->t('user_login_success', 'Đăng nhập thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::referrer());
    }

    public function logout()
    {
        $this->model->removeLogined();
        VSRedirect::to(VSRequest::referrer());
    }
}
