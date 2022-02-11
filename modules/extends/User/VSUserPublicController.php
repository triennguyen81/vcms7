<?php

/**
 * Class VSUserPublicController
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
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
        $this->model = VSModel::load($this);
        $this->modelCategory = VSModel::load('Category');

        // Module breadcrumb
        if (!empty($this->request->vs(0)) && VSSetting::s($this->request->vs(0) . '_show_module_breadcrumb', 1)) {
            $link = (!$this->request->vs(1) || $this->request->vs(1) == 'index') ? '' : $this->request->vs(0);
            $this->view->addNav($this->lang->t($this->request->vs(0) . '_nav', ucfirst($this->request->vs(0))), $link);
        }
    }

    /**
     * Process password change. For forgot password.
     * Attention: This is not for logged in user change password.
     * For logged in user, @see VSUserPublicController::postPassword()
     */
    public function postChangePassword()
    {
        $postData = $this->request->post();
        $user = null;
        $errors = [];

        try {
            // Get user
            $userId = VSSession::get('change_password_user_id');
            $user = $this->model->getItem($userId);
        } catch (VSException $e) {
            VSAlert::setError($this->lang->t(
                'user_change_password_not_found',
                'Không tìm thấy người tài khoản để thực hiện đổi mật khẩu'
            ));

            VSRedirect::to('user/register');
        }

        // Compile validation rules
        $valid = [
            'password' => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        ];

        $postData = $this->validate->run($postData, $valid);
        $errors = $this->validate->getErrors($this);

        $password = $this->request->post('password');
        if (!VSPassword::validate($password)) {
            $errors[] = $this->lang->t('error_invalid_password', 'Mật khẩu phải bao gồm ký tự chữ Hoa, chữ thường và số');
        }

        if (empty($errors)) {
            try {
                $data['password'] = VSPassword::hash($postData['password']);

                $userId = $this->model->edit($user->getId(), $data);

                VSAlert::setSuccess($this->lang->t('user_change_password_success', 'Thay đổi mật khẩu thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
                VSUserLoginHandler::createLogin($user->getId(), $remember);
                
                VSRedirect::to('user');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('user/password.forgot.change', ['user' => $user]);
        }
    }

    /**
     * Change password form. This form is different than logged in user change password.
     * This form is after validate token successfully in forgot password process,
     * @see VSUserPublicController::resetPassword() - In this controller.
     * For changing password form of logged in user @see VSUserPublicController::password().
     */
    public function changePassword()
    {
        // Get user id from session
        $userId = VSSession::get('change_password_user_id');
        $user = null;

        try {
            // Get user
            $user = $this->model->getItem($userId);
        } catch (VSException $e) {
            VSAlert::setError($this->lang->t(
                'user_change_password_not_found',
                'Không tìm thấy người tài khoản để thực hiện đổi mật khẩu'
            ));

            VSRedirect::to('user/register');
        }

        // Render change password form
        $this->view->render('user/password.change', [
            'user' => $user,
        ]);
    }

    public function postResetPassword()
    {
        $data = $this->request->post();
        // Verify captcha
        if (!VSCaptcha::verify($data['captcha'])) {
            VSAlert::setError($this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng'));
            VSRedirect::to('user/resetpassword');
        }

        $token = $this->request->post('token');
        $email = $this->request->post('email');
        VSRedirect::to('user/resetpassword/' . $token . '/' . $email);
    }

    public function resetPassword()
    {
        $token = $this->request->vs(2);
        // If token is empty, redirect to pre-reset password form
        if (empty($token)) {
            $this->view->render('user/password.reset');
            return;
        }

        try {
            $email = $this->request->vs(3);
            $modelPasswordReset = VSModel::load($this->model, 'PasswordReset');
            $resetEntity = $modelPasswordReset->getByEmail($email);

            if (!VSPassword::verify($token, $resetEntity->getToken())) {
                throw new VSException('Mã xác thực không đúng', 'user_reset_password_wrong_token');
            }

            VSSession::set('change_password_user_id', $resetEntity->getUserId());
            VSRedirect::to('user/changepassword');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('user/password.reset');
        }
    }

    /**
     * Forgot password process.
     */
    public function postForgotPassword()
    {
        $data = $this->request->post();

        // Validate email
        $this->validate->run($this->request->post(), [
            'email' => 'required|valid_email',
        ]);

        $errors = $this->validate->getErrors($this);
        // Verify captcha
        if (VSSetting::s('user_forgot_password_require_captcha', 0) && !VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng');
        }

        if (empty($errors)) {
            try {
                // Create token
                $token = VSString::random(64);
                $user = $this->model->getByEmail($data['email']);

                if(null === $user) {
                    throw new VSException(VSString::format(
                        $this->lang->t('user_forgotpassword_noemail', 'Không tìm thấy người dùng với email <b>%s</b>. Email này có thể chưa được đăng ký.'),
                        $data['email']
                    ));
                }
                $resetData = [
                    'user_id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'token' => VSPassword::hash($token),
                ];

                $modelPasswordReset = VSModel::load($this->model, 'PasswordReset');
                $modelPasswordReset->add($resetData);

                $mail = VSMail::getInstance();
                $mail->addTo($user->getEmail(), $user->getName());
                $mail->setSubject(
                    '[' . VSSetting::s('global_website_name', 'Viet Solution') . '] ' .
                    $this->lang->t('user_forgot_password_email_title', 'Phục hồi mật khẩu')
                );

                $mail->setMessage($this->view->render('user/password.forgot.email', [
                    'user' => $user,
                    'token' => $token,
                ], false));
                $mail->send();

                $this->view->render('user/password.forgot.success', [
                    'user' => $user,
                ]);
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }
        
        if (VSSetting::s('user_use_modal_forgot', 0)) {
            VSSessionFlash::set('forgot_error_messages', $errors);
            VSRedirect::to(VSRequest::referrer());
        }

        VSAlert::setError($errors);
        VSRedirect::to('user/forgotpassword');
    }

    /**
     * Forgot password form.
     */
    public function forgotPassword()
    {
        $captcha = VSCaptcha::create();

        $this->view->render('user/password.forgot', [
            'captcha' => $captcha->imageURL(),
        ]);
    }

    /**
     * Change password process.
     * This process usually called from logged in user change password form.
     */
    public function postPassword()
    {
        $user = VSUserLoginHandler::check();

        $postData = $this->request->post();

        $condValid = [
            'password' => 'min_len,6',
            'confirm_password' => 'equalsfield,password',
        ];

        $postData = $this->validate->run($postData, $condValid);
        $errors = $this->validate->getErrors($this);

        // Just check when old password is not null (register by 3rd-party)
        if ($user->getPassword() !== null) {
            if (!VSPassword::verify($postData['current_password'], $user->getPassword())) {
                $errors[] = $this->lang->t('user_wrong_current_password', 'Mật khẩu hiện tại không đúng. <a href="user/forgotpassword">Quên mật khẩu?</a>.');
            }
        }

        $password = $this->request->post('password');
        if (!VSPassword::validate($password)) {
            $errors[] = $this->lang->t('user_invalid_password', 'Mật khẩu phải bao gồm ký tự chữ Hoa, chữ thường và số');
        }

        if (empty($errors)) {
            try {
                $data['password'] = VSPassword::hash($password);

                $userId = $this->model->edit($user->getId(), $data);
                VSAlert::setSuccess($this->lang->t('user_change_password_success', 'Thay đổi mật khẩu thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));

                VSRedirect::to('user');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('User/password');
    }

    /**
     * Change password form.
     */
    public function password()
    {
        VSUserLoginHandler::check();

        $this->view->make();
    }

    /**
     * User index page
     */
    public function index()
    {
        $user = VSUserLoginHandler::check();

        if (empty(VSSetting::s('user_use_index', 1))) {
            // Some site don't use index page and use account page instead
            VSRedirect::to('user/account');
        }

        $this->__verifyEmailCheck($user);
        VSEvent::trigger('user/info');

        $this->view->make();
    }

    /**
     * Login form.
     */
    public function login()
    {
        // Login return URL
        $loginReturnURL = VSUserLoginHandler::get('return');
        // If user already login, redirect to user control panel
        if (VSUserLoginHandler::isLoggedIn()) {
            VSUserLoginHandler::flush();

            if (empty($loginReturnURL)) {
                VSRedirect::to('user');
            } else {
                VSRedirect::to($loginReturnURL);
            }
        }

        if (VSSetting::s('user_use_modal_login', 1)) {
            VSSessionFlash::set('force_login', true);
            // Redirect to home page if using modal login
            VSRedirect::to('');
        }

        // Make captcha, just in case login form combined with register
        $captcha = VSCaptcha::create();

        $this->view->addNav($this->lang->t('user_login_nav', 'Đăng nhập'), 'login');

        $this->view->make(array(
            'returnURL' => $loginReturnURL,
            'captcha' => $captcha->imageURL(),
        ));
    }

    public function register()
    {
        // Make captcha, just in case login form combined with register
        $captcha = VSCaptcha::create();

        $this->view->make([
            'captcha' => $captcha->imageURL(),
        ]);
    }

    /**
     * Process verify from user manually input
     *
     * @return void
     */
    public function postVerify() {
        $data = $this->request->post();
        // Verify captcha
        // if (!VSCaptcha::verify($data['captcha'])) {
        //     VSAlert::setError($this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng'));
        //     VSRedirect::to('user/resetpassword');
        // }

        $token = $this->request->post('token');
        $email = $this->request->post('email');

        if(empty($token)) {
            VSAlert::setError($this->lang->t('user_verify_token_empty', 'Bạn chưa nhập mã xác thực'));
        }

        if(empty($email)) {
            VSAlert::setError($this->lang->t('user_verify_email_empty', 'Bạn chưa nhập email'));
        }

        VSRedirect::to(
            VSString::trim('user/verify/' . $token . '/' . $email,'/')
        );
    }

    /**
     * Verify user email process.
     *
     * @return void
     */
    public function verify()
    {
        $token = $this->request->vs(2);
        // If token is empty, render to verify form
        if (empty($token)) {
            $this->view->render('user/verify.form');
            return;
        }

        try {
            $email = $this->request->vs(3);
            $modelVerify = VSModel::load($this->model, 'Verify');

            $modelVerify->start();
            $verifyEntity = $modelVerify->getByEmail($email);

            if (!VSPassword::verify($token, $verifyEntity->getToken())) {
                throw new VSException('Mã xác thực không đúng', 'user_verify_email_wrong_token');
            }
            // Remove all tokens of this email
            $modelVerify->removeByEmail($email);
            // Update user data
            $user = $this->model->getByEmail($email);
            $this->model->updateField($user->getId(), 'is_verified', 1);
            
            $modelVerify->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('user_verify_email_success', 'Bạn đã xác nhận email <b>%s</b> thành công'),
                $user->getEmail()
            ));

            VSRedirect::to('user/account');
        } catch (VSException $e) {
            $modelVerify->back();
            VSAlert::setError($e->message());

            $this->view->render('user/verify.form');
        }
    }

    /**
     * Process register form submit
     *
     * @return void
     */
    public function postRegister():void
    {
        $postData = $this->request->post();

        // Compile birthday
        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            $day = intval($postData['day']);
            if ($day < 10) {
                $postData['day'] = '0' . $day;
            }
            $month = intval($postData['month']);
            if ($month < 10) {
                $postData['month'] = '0' . $month;
            }

            $postData['birthday'] = $postData['year'] . '-' . $postData['month'] . '-' . $postData['day'];
        }

        // Custom validation
        if (
            isset($postData['day'])
            && (intval($postData['day']) < 1 || intval($postData['day']) > 31)
        ) {
            $errors[] = $this->lang->t('user_register_invalid_day', 'Ngày bạn nhập vào không hợp lệ');
        }
        if (
            isset($postData['month'])
            && (intval($postData['month']) < 1 || intval($postData['month']) > 12)
        ) {
            $errors[] = $this->lang->t('user_register_invalid_month', 'Tháng bạn nhập vào không hợp lệ');
        }
        if (isset($postData['year'])) {
            $currentYear = intval(date('Y'));
            if (intval($postData['year']) < ($currentYear - 100) || intval($postData['year']) > ($currentYear - 13)) {
                $errors[] = $this->lang->t('user_register_day_error', 'Năm bạn nhập vào không hợp lệ');
            }
        }

        // Set to female
        if ($postData['gender'] != 1) {
            $postData['gender'] = 2;
        }

        $this->validate->filterRules([
            'gender' => 'sanitize_numbers',
        ]);
        // Compile validation rules
        $valid = [
            'email' => 'required|valid_email',
            'password' => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        ];

        // Other custom validation rules
        if (VSSetting::s('user_birthday_required', 0)) {
            $valid['birthday'] = 'required|date';
        } elseif (isset($postData['birthday'])) {
            $valid['birthday'] = 'date';
        }

        if (VSSetting::s('user_name_required', 1)) {
            $valid['name'] = 'required';
        }

        if (isset($postData['first_name'])) {
            $valid['first_name'] = 'required';
        }

        if (isset($postData['last_name'])) {
            $valid['last_name'] = 'required';
        }

        if (VSSetting::s('user_phone_required', 0)) {
            $valid['phone'] = 'required';
        }

        if (isset($postData['province']) && empty($postData['province'])) {
            $valid['province'] = 'required';
        }

        if (isset($postData['district']) && empty($postData['province'])) {
            $valid['district'] = 'required';
        }

        if (isset($postData['ward']) && empty($postData['province'])) {
            $valid['ward'] = 'required';
        }

        if (isset($postData['address'])) {
            $valid['address'] = 'required';
        }

        $postData = $this->validate->run($postData, $valid);
        $errors = $this->validate->getErrors($this);

        if ($this->model->checkExistEmail($this->request->post('email'))) {
            $errors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        $password = $this->request->post('password');
        if (!VSPassword::validate($password)) {
            $errors[] = $this->lang->t('error_invalid_password', 'Mật khẩu phải bao gồm ký tự chữ Hoa, chữ thường và số');
        }

        if (VSSetting::s('user_register_require_captcha', 1) && !VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng');
        }
        
        // Validation fail, save data and error messages to session.
        if (!empty($errors)) {
            VSAlert::setError($errors);

            VSUserRegisterHandler::flagError();
            VSUserRegisterHandler::set('data', $this->request->post());
            VSUserRegisterHandler::set('return', $this->request->post('return'));
            
            VSRedirect::to(VSRequest::referrer());
        }

        // For version  >= 1.1
        if (!isset($postData['first_name']) && !isset($postData['last_name'])) {
            $postData['first_name'] = VSString::getLast($postData['name'], ' ');
            $postData['last_name'] = VSString::removeLast($postData['name'], ' ');
        }

        /**
         * Add register data to database
         */
        try {
            $postData['password'] = VSPassword::hash($postData['password']);
            $postData['status'] = 1;

            $this->model->start();
            $userId = $this->model->add($postData);
            $user = $this->model->getItem($userId);
            $this->model->end();

            // Flush all error data
            VSUserRegisterHandler::flush();
            VSUserRegisterHandler::flagSuccess();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('user_register_success', 'Bạn đã đăng ký thành công tài khoản với email <b>%s</b>'),
                $user->getEmail()
            ));
        } catch (VSException $e) {
            $this->model->back();
            $errors[] = $e->message();
            VSAlert::setError($errors);

            VSUserRegisterHandler::flagError();
            VSUserRegisterHandler::set('data', $this->request->post());
            VSUserRegisterHandler::set('return', $this->request->post('return'));

            VSRedirect::to(VSRequest::referrer());
        }

        /**
         * Move send mail process here to prevent SMTP error block register
         */
        if(VSSetting::s('user_register_require_verify_email',1)) {
            try {
                $this->__sendVerifyEmail($user);

                VSAlert::setWarning(VSString::format(
                    $this->lang->t('user_register_verify_email', 'Bạn cần xác thực email để hoàn tất quá trình đăng ký. Chúng tôi đã gửi email đến <b>%s</b> để xác thực email của bạn.'),
                    $user->getEmail()
                ));
            } catch(VSException $e) {
                VSAlert::setError($e->message());
            }
        }

        /**
         * Auto login after finished register
         */
        if (VSSetting::s('user_register_auto_login', 1)) {
            try {
                if (VSModule::checkInstall('Coin')
                    && VSSetting::s('coin_add_account_on_register', 0) == 1) {
                    $modelCoin = VSModel::load('Coin');
                    $modelCoin->addAccount($user);
                }

                VSUserLoginHandler::createLogin($user->getId(), true);
            } catch (VSException $e) {
                $errorMsg = $this->lang->t('user_register_auto_login_error', 'Tự động đăng nhập sau khi đăng ký thất bại, email đã đăng ký: ') . $this->request->post('email');
                VSAlert::setError($errorMsg);

                VSUserLoginHandler::flagError();
                VSUserLoginHandler::set('data', $this->request->post());
                VSUserLoginHandler::set('return', $this->request->post('return'));

                VSRedirect::to(VSRequest::referrer());
            }
        }

        if ($returnURL = VSUserRegisterHandler::get('return')) {
            VSRedirect::to($returnURL);
        }

        VSRedirect::to(VSRequest::referrer());
    }
        
    private function __sendVerifyEmail(VSUserEntity $user) {
        // Create token
        $token = VSString::random(64);
        $dataVerify = [
            'user_id' => $user->getId(),
            'email' => $user->getEmail(),
            'token' => $token,
        ];

        $modelVerify = VSModel::load($this->model, 'Verify');
        $modelVerify->add($dataVerify);

        $mail = VSMail::getInstance();
        $mail->addTo($user->getEmail(), $user->getName());
        $mail->setSubject(
            '[' . VSSetting::s('global_website_name', 'Viet Solution') . '] ' .
            $this->lang->t('user_verify_email_title', 'Xác nhận email')
        );

        $mail->setMessage($this->view->render('User/verify.email', [
            'user' => $user,
            'token' => $token,
        ], false));

        $mail->send();
    } 

    /**
     * Action to resend verify email
     *
     * @return void
     */
    public function verifyResend():void {
        $user = VSUserLoginHandler::check();

        try {
            $this->__sendVerifyEmail($user);
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('user_verify_email_resend_success', 'Email xác thực gửi đến địa chỉ <b>%s</b> thành công'),
                $user->getEmail()
            ));
        }
        catch(VSEXception $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    private function __buildAddress($data = [])
    {
        if (!empty($data['ward'])) {
            $data['address'] .= ', ' . $this->modelCategory->getItem($data['ward'])->getTitle();
        }

        if (!empty($data['district'])) {
            $data['address'] .= ', ' . $this->modelCategory->getItem($data['district'])->getTitle();
        }

        if (!empty($data['province'])) {
            $data['address'] .= ', ' . $this->modelCategory->getItem($data['province'])->getTitle();
        }

        return $data;
    }

    /**
     * Process user login.
     */
    public function postLogin()
    {
        $data = $this->request->post();
        $postData = $this->validate->run($data, [
            'email' => 'required|valid_email',
            'password' => 'required|min_len,6',
        ]);

        $errors = $this->validate->getErrors($this);
        if (VSSetting::s('user_login_require_captcha', 1) && !VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('error_wrong_captcha', 'Mã bảo mật bạn nhập không đúng');
        }

        // Custom validate
        if (false !== $postData) {
            try {
                $user = $this->model->login($postData);
                // Flush all error data
                VSUserLoginHandler::setUser($user);
                VSUserLoginHandler::flush();
                VSUserLoginHandler::flagSuccess();

                VSAlert::setSuccess(
                    VSString::format(
                        $this->lang->t('user_login_success', 'Bạn đã đăng nhập thành công tài khoản <b>%s</b>.'),
                        $user->name()
                    ),
                    $this->lang->t('global_congratulation', 'Xin chúc mừng!')
                );

                if (!empty($data['return'])) {
                    VSRedirect::to($data['return']);
                }

                VSRedirect::to(VSRequest::referrer());
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            VSUserLoginHandler::flagError();
            VSUserLoginHandler::set('data', $this->request->post());
            VSUserLoginHandler::set('return', $this->request->post('return'));

            VSRedirect::to(VSRequest::referrer());
        }
    }

    /**
     * Google login callbck action.
     */
    public function gLogin()
    {
        $google = VSGoogle::getInstance();

        try {
            $profile = $google->loginCallback()->getProfile();

            // Check if user's email already existed
            if (empty($this->model->checkExistEmail($profile['email']))) {
                // Unidentified gender
                $gender = 3;

                $data = array(
                    'email' => $profile['email'],
                    'first_name' => $profile['given_name'],
                    'last_name' => $profile['family_name'],
                    'gender' => $gender,
                    'status' => 1,
                );
                $userId = $this->model->add($data);
            } else {
                $user = $this->model->getByEmail($profile['email']);
                $userId = $user->getId();
            }

            // $this->model->createLoggedInSession($userId);
            VSUserLoginHandler::createLogin($userId, true);
            VSAlert::setSuccess($this->lang->t('user_login_gl_success', 'Bạn đã đăng nhập thành công thông qua Google'));

            if ($returnURL = VSSessionFlash::get('login_return')) {
                VSRedirect::to($returnURL);
            } else {
                VSRedirect::to($google->getCalledPath());
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($google->getCalledPath());
        }
    }

    /**
     * Facebook login callback action.
     */
    public function fbLogin()
    {
        $fb = VSFacebook::getInstance();

        try {
            // Check login callback & get facebook public profile
            $profile = $fb->loginCallback()->getProfile('email,first_name,last_name,gender');

            // Checking if user's email already existed
            if (empty($this->model->checkExistEmail($profile['email']))) {
                // Creating new user
                $gender = 1;
                if ($profile['gender'] == 'female') {
                    $gender = 2;
                } else {
                    $gender = 3;
                }

                $data = array(
                    'email' => $profile['email'],
                    'first_name' => $profile['first_name'],
                    'last_name' => $profile['last_name'],
                    'gender' => $gender,
                    'status' => 1,
                );

                $userId = $this->model->add($data);
            } else {
                $user = $this->model->getByEmail($profile['email']);
                $userId = $user->getId();
            }

            $this->model->createLoggedInSession($userId);
            VSAlert::setSuccess($this->lang->t('user_login_fb_success', 'Bạn đã đăng nhập thành công thông qua Facebook'));

            if ($returnURL = VSSessionFlash::get('login_return')) {
                VSRedirect::to($returnURL);
            } else {
                VSRedirect::to($fb->getCalledPath());
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($fb->getCalledPath());
        }
    }

    public function postAccount()
    {
        $user = VSUserLoginHandler::check();
        $postData = $this->request->post();

        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {

            if ($postData['day'] < 10) {
                $postData['day'] = '0' . intval($postData['day']);
            }

            if ($postData['month'] < 10) {
                $postData['month'] = '0' . intval($postData['month']);
            }

            $postData['birthday'] = $postData['year'] . '-' . $postData['month'] . '-' . $postData['day'];
        } elseif (!empty($postData['birthday'])) {
            $dt = VSDateTime::createFromFormat('d/m/Y', $postData['birthday']);
            $postData['birthday'] = $dt->format('Y-m-d');
        }

        $this->validate->filterRules([
            'gender' => 'sanitize_numbers',
        ]);

        $condValid = [
            'name' => 'required',
            'birthday' => 'date',
        ];

        // Ignore if change password is not set
        if (isset($postData['change_password'])) {
            if (!empty($postData['password'])) {
                $condValid['password'] = 'min_len,6';
                $condValid['confirm_password'] = 'equalsfield,password';
            }
        }

        $postData = $this->validate->run($postData, $condValid);
        $errors = $this->validate->getErrors($this);

        // Ignore if change password is not set
        if (isset($postData['change_password']) && $postData['change_password'] != '') {
            // Check if password is input
            if (!empty(VSRequest::post('password'))) {
                $postData['password'] = VSPassword::hash($postData['password']);
            }
            // Just check when old password is not null (register by 3rd-party)
            if ($user->getPassword() !== null) {
                if (!VSPassword::verify($postData['current_password'], $userLoggedIn->getPassword())) {
                    $errors[] = $this->lang->t('user_wrong_current_password', 'Mật khẩu hiện tại không đúng.');
                }
            }
        }

        if ($user->getEmail() != VSRequest::post('email') && $this->model->checkExistEmail(VSRequest::post('email'), $user->getEmail())) {
            $errors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            VSRedirect::to('user/account');
        }

        if (empty($postData['password']) || !isset($postData['change_password'])) {
            unset($postData['password']);
        }

        // For version >= 1.1
        if (!isset($postData['first_name']) && !isset($postData['last_name'])) {
            $postData['first_name'] = VSString::getLast($postData['name'], ' ');
            $postData['last_name'] = VSString::removeLast($postData['name'], ' ');
        }

        /*$this->modelTypes = VSFileType::getInstance();
        $inputFiles       = $this->request->files('file');
        $notError         = 0;
        if (is_array($inputFiles) && !empty($inputFiles)) {
        if ($inputFiles['error'] == UPLOAD_ERR_OK) {
        $fileNameSafe = VSFile::filterName($inputFiles['name']);
        $fileExt      = VSFile::getExtension($fileNameSafe);
        $dataFiles    = array(
        'name'          => VSFile::getName($fileNameSafe),
        'extension'     => $fileExt,
        'types_id'      => $this->modelTypes->getIdByExt($fileExt),
        'size'          => intval($inputFiles['size'][$k]),
        'real_folder'   => date('Y-m-d'),
        'categories_id' => $folderId,
        );
        $filesDir = VS_UPLOAD_PATH . 'avatar' . DS;

        // If file type not exists
        if (!$dataFiles['types_id']) {
        VSAlert::setError(sprintf($this->lang->t(VSRequest::vs(0) . '_type_not_exist', 'Loại file %s không tồn tại'), $fileExt));
        }

        // if file folders not exists then create it
        if (!is_dir($filesDir) || !file_exists($filesDir)) {
        mkdir($filesDir, 0777, true); // create files folders
        }

        $filesPath = $filesDir . $dataFiles['name'] . '.' . $dataFiles['extension'];
        // if file name has exists then rename file name with timestamp suffix
        if (is_file($filesPath) && file_exists($filesPath)) {
        $dataFiles['name'] .= '-' . time();
        $fileNameSafe = $dataFiles['name'] . '.' . $dataFiles['extension'];
        $filesPath    = $filesDir . $fileNameSafe;
        }

        if (move_uploaded_file($inputFiles['tmp_name'], $filesPath)) {
        $postData['avatar'] = $fileNameSafe;
        } else {
        VSDebug::logError(sprintf('Lỗi di chuyển file [%s] từ thư mục tạm đến thư mục upload.'), $inputFiles['name'][$k]);
        }
        }
        }*/

        try {
            $userId = $this->model->edit($user->getId(), $postData);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('user/account');
        }

        VSAlert::setSuccess($this->lang->t('user_update_account_success', 'Cập nhật thông tin tài khoản thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::vs(0) . '/' . VSRequest::vs(1));
    }

    /**
     * Process update receiver data.
     */
    public function postReceiver()
    {
        $user = VSUserLoginHandler::check();
        $postData = $this->request->post();
        $userLoggedIn = $this->model->getLoggedIn();
        $errors = [];

        // Compile birthday info
        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {

            if ($postData['day'] < 10) {
                $postData['day'] = '0' . $postData['day'];
            }

            if ($postData['month'] < 10) {
                $postData['month'] = '0' . $postData['month'];
            }

            $postData['birthday'] = $postData['year'] . '-' . $postData['month'] . '-' . $postData['day'];
        }

        // Custom validation
        if (
            isset($postData['day'])
            && (intval($postData['day']) < 1 || intval($postData['day']) > 31)
        ) {
            $errors[] = $this->lang->t('user_info_invalid_day', 'Ngày bạn nhập vào không hợp lệ.');
        }
        if (
            isset($postData['month'])
            && (intval($postData['month']) < 1 || intval($postData['month']) > 12)
        ) {
            $errors[] = $this->lang->t('user_info_invalid_month', 'Tháng bạn nhập vào không hợp lệ');
        }
        if (isset($postData['year'])) {
            $currentYear = intval(date('Y'));
            if (intval($postData['year']) < ($currentYear - 100) || intval($postData['year']) > ($currentYear - 13)) {
                $errors[] = $this->lang->t('user_info_day_error', 'Năm bạn nhập vào không hợp lệ');
            }
        }

        // Set to female
        if (!isset($postData['gender']) || $postData['gender'] != 1) {
            $postData['gender'] = 2;
        }

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
        ));

        $valid = array(
            'address' => 'required',
            'phone' => 'required',
        );

        // Other custom validation rules
        if (isset($postData['birthday'])) {
            $valid['birthday'] = 'date';
        }
        // Just one case
        if (isset($postData['name'])) {
            $valid['name'] = 'required';
        } else {
            $valid['first_name'] = 'required';
            $valid['last_name'] = 'required';
        }

        // Location validate
        if (VSSetting::s('user_receiver_force_input_area', 0) == 1) {
            $valid['province'] = 'required';
            $valid['district'] = 'required';
            $valid['ward'] = 'required';
        }

        $postData = $this->validate->run($postData, $valid);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                // Compile first and last name from name
                if (!isset($postData['first_name']) && !isset($postData['last_name'])) {
                    $postData['first_name'] = VSString::getLast($postData['name'], ' ');
                    $postData['last_name'] = VSString::removeLast($postData['name'], ' ');
                }

                $modelReceiver = VSModel::load($this->model, 'Receiver');
                $receiver = $modelReceiver->getByUser($user);

                $postData['user_id'] = $user->getId();
                if (false === $receiver) {
                    $modelReceiver->add($postData);
                } else {
                    $modelReceiver->edit($receiver->getId(), $postData);
                }

                VSAlert::setSuccess($this->lang->t('user_update_account_success', 'Cập nhật thông tin tài khoản thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
                VSRedirect::to('User/receiver');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('User/receiver');
    }

    /**
     * Update receiver info for order.
     */
    public function receiver()
    {
        $user = VSUserLoginHandler::check();

        $modelReceiver = VSModel::load($this->model, 'Receiver');
        $receiver = $modelReceiver->getByUser($user);

        // Make receiver default info is user info
        if (false === $receiver) {
            $receiver = $user;
        }

        $provinces = [];
        $district = [];
        $wards = [];
        if (VSSetting::s('user_use_location_module', 0) == 1) {
            try {
                $modelLocation = VSModel::load('Location');
                $locController = $modelLocation->getAPIController();
                $provinces = $locController->getProvinces();
                $districts = $locController->getAreas($receiver->getProvince(), 'district');
                $wards = $locController->getAreas($receiver->getDistrict(), 'ward');
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }

        $this->view->addNav($this->lang->t('user_receiver_nav', 'Thông tin giao hàng'));

        $this->view->render('User/receiver', array(
            'receiver' => $receiver,
            'receiver_provinces' => $provinces,
            'receiver_districts' => $districts,
            'receiver_wards' => $wards,
        ));
    }

    private function __verifyEmailCheck(VSUserEntity $user) {
        /**
         * Move send mail process here to prevent SMTP error block register
         */
        if(!VSSetting::s('user_register_require_verify_email',1)) return;

        if(!$user->getIsVerified()) {
            VSAlert::setWarning(VSString::format(
                $this->lang->t('user_require_verify_email', '
                    Bạn cần xác thực email để hoàn tất quá trình đăng ký và sử dụng đầy đủ các tính năng của hệ thống.
                    Chúng tôi đã gửi email đến <b>%s</b> để xác thực email của bạn khi hoàn tất quá trình đăng ký.
                    Bạn không nhận được email? <a href="user/verifyresend"><b>Bấm vào đây</b></a> để nhận email xác thực.
                '),
                $user->getEmail()
            ));
        }
    }

    /**
     * Edit account info form.
     */
    public function account()
    {
        $user = VSUserLoginHandler::check();
        $this->__verifyEmailCheck($user);
        
        $vars = ['user' => $user];
        if (VSSetting::s('user_use_location_module', 0) == 1) {
            try {
                $modelLocation = VSModel::load('Location');
                $apiController = $modelLocation->getAPIController();
                $vars['provinces'] = $locController->getProvinces();
                $vars['districts'] = $locController->getAreas($user->getProvince(), 'district');
                $vars['wards'] = $locController->getAreas($user->getDistrict(), 'ward');
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }

        $this->view->addNav($this->lang->t('user_account_nav', 'Thông tin tài khoản'));
        $this->view->make($vars);
    }

    public function logout()
    {
        $to = $this->request->get('to');
        VSUserLoginHandler::removeLoggedIn();

        // Logout event triggering
        VSEvent::trigger('user/logout');

        if (!empty($to)) {
            if ($to == 'home') {
                VSRedirect::to('');
            }

            VSRedirect::to($to);
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function addAddress()
    {
        VSUserLoginHandler::check();

        $this->view->render('User/address.form', [
            'user' => $user,
        ]);
    }

    public function postSaveAddress()
    {
        $user = VSUserLoginHandler::check();

        $addressId = $this->request->vs(2);

        $modelAddress = VSModel::load($this->model, 'Address');
        if (!empty($addressId)) {
            try {
                $address = $modelAddress->getItem($addressId);
            } catch (VSException $e) {
                $address = null;
            }
        }

        $this->validate->filterRules([
            'zip_code' => 'sanitize_numbers',
        ]);

        // Compile validation rules
        $valid = [
            'country' => 'required',
            'full_name' => 'required',
            'address' => 'required',
            'province' => 'required',
            'zip_code' => 'required',
            'phone' => 'required',
        ];

        $postData = $this->validate->run($this->request->post(), $valid);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $postData['user_id'] = $user->getId();

                $modelAddress->start();
                if (null === $address) {
                    $modelAddress->add($postData);
                    $message = $this->lang->t('user_address_add_success', 'Thêm địa chỉ mới thành công!');
                } else {
                    $modelAddress->edit($address->getId(), $postData);
                    $message = $this->lang->t('user_address_edit_success', 'Cập nhật địa chỉ thành công');
                }
                $modelAddress->end();

                VSAlert::setSuccess($message);
                VSRedirect::to('user/address');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('User/address.form', [
            'user' => $user,
            'address' => $modelAddress->parseInput($this->request->post()),
        ]);
    }

    public function address()
    {
        $user = VSUserLoginHandler::check();

        $modelAddress = VSModel::load($this->model, 'Address');
        $addresses = $modelAddress->getByUser($user);
        // ddd($addresses);
        $this->view->render('User/address', [
            'addresses' => $addresses,
        ]);
    }

    public function editAddress()
    {
        $user = VSUserLoginHandler::check();
        $addressId = $this->request->vs(2);

        try {
            $modelAddress = VSModel::load($this->model, 'Address');
            $address = $modelAddress->getItem($addressId);

            $this->view->render('User/address.form', [
                'address' => $address,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::referrer());
        }
    }

    public function deleteAddress()
    {
        try {
            $user = VSUserLoginHandler::check();
            $addressId = $this->request->vs(2);
            $modelAddress = VSModel::load($this->model, 'Address');

            $modelAddress->start();
            $address = $modelAddress->remove($addressId);
            $modelAddress->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('user_delete_address_success', 'Xóa địa chỉ <b>%s</b> thành công!'),
                $address->getFullName()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('user/address');
    }

    public function setDefaultAddress()
    {
        $user = VSUserLoginHandler::check();
        $field = $this->request->vs(2);
        $addressId = $this->request->vs(3);

        try {
            $modelAddress = VSModel::load($this->model, 'Address');
            $modelAddress->start();
            $address = $modelAddress->setDefaultField($user, $field, $addressId);
            $modelAddress->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('user_address_set_default_success', 'Địa chỉ <b>%s</b>  đã được thiết lập mặc định!'),
                $address->getFullName()
            ));
        } catch (VSException $e) {
            $modelAddress->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to('user/address');
    }
    public function getAddress()
    {
        $user = VSUserLoginHandler::check();
        $addressId = $this->request->vs(2);
        $modelAddress = VSModel::load($this->model, 'Address');
        $address = $modelAddress->getItem($addressId);
        $arr = $address->toArray();
        VSJson::response($arr);
        
    }
}
