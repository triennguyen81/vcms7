<?php
/**
 * Class VSUserPublicController
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelCategory=VSModel::getInstance()->load('Category');
        $this->view->setTitleTag($this->lang->t('user_page_title', 'Tài khoản của tôi'));
    }

    private function __checkLogin()
    {
        if (!$user = $this->model->getLoggedIn()) {
            // Login return URL
            VSSession::set('login_return',$this->request->vs());
            $this->setErrors($this->lang->t('user_must_login',"Bạn phải đăng nhập để thực hiện chức năng yêu cầu"));
            VSRedirect::to('user/login');
        }

        return $user;
    }

    /**
     * Process password change. For forgot password.
     */
    public function postChangePassword() {
        $postData = $this->request->post();
        $user = null;
        $errors = array();

        try {
            // Get user
            $userId = VSSession::get('change_password_user_id');
            $user = $this->model->getItem($userId);
        }
        catch(VSException $e) {
            $errors[] = $e->message();
        }

        // Compile validation rules
        $valid = array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        );

        $postData = $this->validate->run($postData, $valid);
        $errors   = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                $data['password'] = VSPassword::hash($postData['password']);

                $userId = $this->model->edit($user->getId(), $data);

                $this->setMessage($this->lang->t('user_change_password_success', 'Thay đổi mật khẩu thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
                $this->model->createLoggedInSession($user->getId());
                VSRedirect::to("user/account");
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            $this->view->render('user/password.change',array('user' => $user));
        }
    }

    /**
     * Change password form.
     */
    public function changePassword() {
        // Get user id
        $userId = VSSession::get('change_password_user_id');
        $user = null;

        try {
            // Get user
            $user = $this->model->getItem($userId);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }
        // Render change password form
        $this->view->render('user/password.change',array(
            'user' => $user,
        ));
    }

    public function postResetPassword() {
        $data = $this->request->post();
        // Verify captcha
        if (!VSCaptcha::verify($data['captcha'])) {
            $this->setErrors($this->lang->t('error_wrong_captcha',"Mã bảo mật bạn nhập không đúng"));
            VSRedirect::to("user/resetpassword");
        }

        $token = $this->request->post('token');
        $email = $this->request->post('email');
        VSRedirect::to("user/resetpassword/".$token."/".$email);
    }

    public function resetPassword() {
        $token = $this->request->vs(2);
        // If token is empty, redirect to pre-reset password form
        if(empty($token)) {
            $this->view->render('user/password.reset');
            return;
        }

        try {
            $email = $this->request->vs(3);
            $modelPasswordReset = VSModel::getInstance()->load($this->model,"PasswordReset");
            $resetEntity = $modelPasswordReset->getByEmail($email);

            if(!VSPassword::verify($token,$resetEntity->getToken())) {
                throw new VSException("Mã xác thực không đúng",'user_reset_password_wrong_token');
            }

            VSSession::set('change_password_user_id',$resetEntity->getUserId());
            VSRedirect::to('user/changepassword');
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('user/password.reset');
        }
    }

    /**
     * Forgot password process.
     */
    public function postForgotPassword() {
        $data = $this->request->post();

        try {
            // Verify captcha
            if (!VSCaptcha::verify($data['captcha'])) {
                throw new VSException("Mã bảo mật bạn nhập không đúng",'error_wrong_captcha');
            }
            // Validate email
            $valid = $this->validate->run($this->request->post(), array(
                'email' => 'required|valid_email',
            ));

            if ($valid === false) {
                $this->setErrors($this->validate->getErrors($this));
                VSRedirect::to('user/forgotpassword');
            }
            // Create token
            $token = VSString::random(64);
            $user = $this->model->getByEmail($data['email']);

            $resetData = array(
                'user_id' => $user->getId(),
                'email' => $user->getEmail(),
                'token' => VSPassword::hash($token)
            );

            $modelPasswordReset = VSModel::getInstance()->load($this->model,"PasswordReset");
            $modelPasswordReset->add($resetData);

            $mail = VSMail::getInstance();
            $mail->setTo($user->getEmail(), $user->getName());
            $mail->setSubject(
                $this->lang->t('user_forgot_password_email_title',"Phục hồi mật khẩu").
                " - ".VSSetting::s('global_website_name',"Viet Solution")
            );
            $mail->setMessage($this->view->render('user/password.forgot.email', array(
                'user' => $user,
                'token' => $token
            ), false));
            $mail->send();

            $this->view->render('user/password.forgot.success',array(
                'user' => $user
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('user/forgotpassword');
        }
    }

    /**
     * Forgot password form.
     */
    public function forgotPassword() {
        $this->view->render('user/password.forgot');
    }

    /**
     * Change password process.
     */
    public function postPassword()
    {
        $this->__checkLogin();

        $postData     = $this->request->post();
        $userLoggedIn = $this->model->getLoggedIn();

        $condValid = array(
            'password'         => 'min_len,6',
            'confirm_password' => 'equalsfield,password',
        );

        $postData = $this->validate->run($postData, $condValid);
        $errors   = $this->validate->getErrors($this);

        // Just check when old password is not null (register by 3rd-party)
        if ($userLoggedIn->getPassword() !== null) {
            if (!VSPassword::verify($postData['current_password'], $userLoggedIn->getPassword())) {
                $errors[] = $this->lang->t('user_wrong_current_password', "Mật khẩu hiện tại không đúng.");
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            // $this->view->render('User/password');
            $this->view->render('User/account');
            return;
        }

        $data['password'] = VSPassword::hash($postData['password']);

        try {
            $userId = $this->model->edit($userLoggedIn->getId(), $data);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            // $this->view->render('User/password');
            $this->view->render('User/account');
            return;
        }

        $this->setMessage($this->lang->t('user_change_password_success', 'Thay đổi mật khẩu thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        // VSRedirect::to(VSRequest::vs(0) . "/" . VSRequest::vs(1));
        $this->view->render('User/account');
    }

    /**
     * Change password form.
     */
    public function password()
    {
        $userLoggedIn = $this->__checkLogin();
        $this->view->make();
    }

    public function index()
    {
        $userLoggedIn = $this->__checkLogin();
        $this->view->addNav($this->lang->t('user_index_nav', "Tài khoản của tôi"));
        $this->view->make(array(
        ));
    }

    /**
     * Login form.
     */
    public function login()
    {
        // Login return URL
        $loginReturnURL = VSSession::get('login_return');
        // If user already login, redirect to user control panel
        $user = $this->model->getLoggedIn();
        if($user instanceof VSUserEntity) {
            if(empty($loginReturnURL)) VSRedirect::to('user');
            else VSRedirect::to($loginReturnURL);
        }

        if(VSSetting::s('user_use_modal_login',1)) {
            if(!empty($loginReturnURL)) {
                VSSessionFlash::set('login_return',$loginReturnURL);
                VSSessionFlash::set('login_error_messages', array($this->lang->t('user_must_login',"Bạn phải đăng nhập để thực hiện chức năng yêu cầu")));
            }
            VSSessionFlash::set('force_login',true);
            VSRedirect::to('');
        }

        // Make captcha, just in case login form combined with register
        $captcha = VSCaptcha::getInstance()->create();

        $this->view->make(array(
            'returnURL' => $loginReturnURL,
            'captcha'   => $captcha->imageURL(),
        ));
    }

    public function register()
    {
        // Make captcha, just in case login form combined with register
        $captcha = VSCaptcha::getInstance()->create();

        $this->view->make(array(
            'captcha' => $captcha->imageURL(),
        ));
    }

    public function postRegister()
    {
        $postData = $this->request->post();

        // Compile birthday
        if (!empty($postData['day']) && !empty($postData['month']) && !empty($postData['year'])) {
            $day = intval($postData['day']);
            if ($day < 10) {
                $postData['day'] = "0{$day}";
            }
            $month = intval($postData['month']);
            if ($month < 10) {
                $postData['month'] = "0{$month}";
            }

            $postData['birthday'] = "{$postData['year']}-{$postData['month']}-{$postData['day']}";
        }

        // Custom validation
        if(isset($postData['day'])
        && (intval($postData['day']) < 1 || intval($postData['day']) > 31)) {
            $errors[] = $this->lang->t('user_register_invalid_day',"Ngày bạn nhập vào không hợp lệ");
        }
        if(isset($postData['month'])
        && (intval($postData['month']) < 1 || intval($postData['month']) > 12)) {
            $errors[] = $this->lang->t('user_register_invalid_month',"Tháng bạn nhập vào không hợp lệ");
        }
        if(isset($postData['year'])) {
            $currentYear = intval(date('Y'));
            if(intval($postData['year']) < ($currentYear-100) || intval($postData['year']) > ($currentYear-13)) {
                $errors[] = $this->lang->t('user_register_day_error',"Năm bạn nhập vào không hợp lệ");
            }
        }

        // Set to female
        if ($postData['gender'] != 1) {
            $postData['gender'] = 2;
        }

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
        ));
        // Compile validation rules
        $valid = array(
            'email'            => 'required|valid_email',
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        );
        // Other custom validation rules
        if (isset($postData['birthday'])) {
            $valid['birthday'] = 'date';
        }

        if (isset($postData['name'])) {
            $valid['name'] = 'required';
        }

        if (isset($postData['first_name'])) {
            $valid['first_name'] = 'required';
        }

        if (isset($postData['last_name'])) {
            $valid['last_name'] = 'required';
        }

        if(isset($postData['province']) && empty($postData['province'])) $valid['province'] = 'required';
        if(isset($postData['district']) && empty($postData['province'])) $valid['district'] = 'required';
        if(isset($postData['ward']) && empty($postData['province'])) $valid['ward'] = 'required';
        if(isset($postData['address'])) $valid['address'] = 'required';

        $postData = $this->validate->run($postData, $valid);
        // $errors   = VSArray::merge($errors,$this->validate->getErrors($this));
        $errors   = $this->validate->getErrors($this);

        if (!VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('error_wrong_captcha', "Mã bảo mật bạn nhập không đúng");
        }

        if ($this->model->checkExistEmail($this->request->post('email'))) {
            $errors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($errors)) {

            $this->setErrors($errors);
            VSSessionFlash::set('register_data', $this->request->post());
            VSSessionFlash::set('register_error_message', $errors);
            VSRedirect::to(VSRequest::referrer());
        }

        // For version 1.1
        if (!isset($postData['first_name']) && !isset($postData['last_name'])) {
            $postData['first_name'] = VSString::getLast($postData['name'], " ");
            $postData['last_name']  = VSString::getFirst($postData['name'], " ");
        }

        $postData['password'] = VSPassword::hash($postData['password']);
        $postData['status'] = 1;

        try {
            $userId = $this->model->add($postData);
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

        if ($returnURL = VSSessionFlash::get('login_return')) {
            VSRedirect::to($returnURL);
        }

        VSRedirect::to(VSRequest::referrer());
    }
    private function __buildAddress($data = array())
    {
        if (!empty($data['ward'])) {
            $data['address'] .= ", " . $this->modelCategory->getItem($data['ward'])->getTitle();
        }

        if (!empty($data['district'])) {
            $data['address'] .= ", " . $this->modelCategory->getItem($data['district'])->getTitle();
        }

        if (!empty($data['province'])) {
            $data['address'] .= ", " . $this->modelCategory->getItem($data['province'])->getTitle();
        }

        return $data;
    }
    public function postLogin()
    {
        $data = $this->request->post();

        $postData = $this->validate->run($data,
            array(
                'email'    => 'required|valid_email',
                'password' => 'required|min_len,6',
            )
        );

        $errors = $this->validate->getErrors($this);
        // Custom validate
        if ($postData !== false) {
            try {
                $this->model->login($postData);
                $this->setMessage($this->lang->t('user_login_success', 'Đăng nhập thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));

                if ($returnURL = VSSessionFlash::get('login_return')) {
                    VSRedirect::to($returnURL);
                }

                VSRedirect::to(VSRequest::referrer());
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            VSSessionFlash::set('login_error_messages', $errors);
            VSSessionFlash::set('login_data', $this->request->post());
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
                    'email'      => $profile['email'],
                    'first_name' => $profile['given_name'],
                    'last_name'  => $profile['family_name'],
                    'gender'     => $gender,
                    'status'     => 1
                );
                $userId = $this->model->add($data);
            } else {
                $user   = $this->model->getByEmail($profile['email']);
                $userId = $user->getId();
            }

            $this->model->createLoggedInSession($userId);
            $this->setMessage($this->lang->t('user_login_gl_success', "Bạn đã đăng nhập thành công thông qua Google"));

            if($returnURL = VSSessionFlash::get('login_return')) {
                VSRedirect::to($returnURL);
            }
            else {
                VSRedirect::to($google->getCalledPath());
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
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
                    'email'      => $profile['email'],
                    'first_name' => $profile['first_name'],
                    'last_name'  => $profile['last_name'],
                    'gender'     => $gender,
                    'status'     => 1
                );

                $userId = $this->model->add($data);
            } else {
                $user   = $this->model->getByEmail($profile['email']);
                $userId = $user->getId();
            }

            $this->model->createLoggedInSession($userId);
            $this->setMessage($this->lang->t('user_login_fb_success', "Bạn đã đăng nhập thành công thông qua Facebook"));

            if($returnURL = VSSessionFlash::get('login_return')) {
                VSRedirect::to($returnURL);
            }
            else {
                VSRedirect::to($fb->getCalledPath());
            }
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to($fb->getCalledPath());
        }
    }

    public function postAccount()
    {
        $this->__checkLogin();
        $postData     = $this->request->post();
        $userLoggedIn = $this->model->getLoggedIn();

        // $birth = explode('/', $postData['birthday']);
        // if (is_array($birth)) {
        //     $postData['day']   = $birth[0];
        //     $postData['month'] = $birth[1];
        //     $postData['year']  = $birth[2];
        // }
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
        if (!isset($postData['gender']) || $postData['gender'] != 1) {
            $postData['gender'] = 2;
        }

        $this->validate->filterRules(array(
            'gender' => 'sanitize_numbers',
        ));

        $condValid = array(
            'name'  => 'required',
            // 'email' => 'required|valid_email',
        );

        // Just validate when birthday is set
        if (isset($postData['birthday'])) {
            $conValid['birthday'] = 'date';
        }

        // Ignore if change password is not set
        if (isset($postData['change_password'])) {
            if (!empty($postData['password'])) {
                $condValid['password']         = 'min_len,6';
                $condValid['confirm_password'] = 'equalsfield,password';
            }
        }

        $postData = $this->validate->run($postData, $condValid);
        $errors   = $this->validate->getErrors($this);

        // Ignore if change password is not set
        if (isset($postData['change_password'])) {
            // Check if password is input
            if (!empty(VSRequest::post('password'))) {
                $postData['password'] = VSPassword::hash($postData['password']);
            }
            // Just check when old password is not null (register by 3rd-party)
            if ($userLoggedIn->getPassword() !== null) {
                if (!VSPassword::verify($postData['current_password'], $userLoggedIn->getPassword())) {
                    $errors[] = $this->lang->t('user_wrong_current_password', "Mật khẩu hiện tại không đúng.");
                }
            }
        }

        if ($userLoggedIn->getEmail() != VSRequest::post('email') && $this->model->checkExistEmail(VSRequest::post('email'), $userLoggedIn->getEmail())) {
            $errors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            $this->view->render('User/account');
            return;
        }

        if (empty($postData['password']) || !isset($postData['change_password'])) {
            unset($postData['password']);
        }

        // For version 1.1
        if (!isset($postData['first_name']) && !isset($postData['last_name'])) {
            $postData['first_name'] = VSString::getLast($postData['name'], " ");
            $postData['last_name']  = VSString::removeLast($postData['name'], " ");
        }
        $this->modelTypes    = VSFileType::getInstance();
        $inputFiles = $this->request->files('file');
        $notError   = 0;
        if (is_array($inputFiles) && !empty($inputFiles)) {
            if ($inputFiles['error'] == UPLOAD_ERR_OK) {
                $fileNameSafe = VSFile::filterFileName($inputFiles['name']);
                $fileExt      = VSFile::getExtension($fileNameSafe);
                $dataFiles    = array(
                    'name'          => VSFile::getName($fileNameSafe),
                    'extension'     => $fileExt,
                    'types_id'      => $this->modelTypes->getIdByExt($fileExt),
                    'size'          => intval($inputFiles['size'][$k]),
                    'real_folder'   => date('Y-m-d'),
                    'categories_id' => $folderId,
                );
                $filesDir = VS_UPLOAD_PATH . "avatar". DS;

                // If file type not exists
                if (!$dataFiles['types_id']) {
                    $this->setErrors(sprintf($this->lang->t(VSRequest::vs(0) . '_type_not_exist', 'Loại file %s không tồn tại'), $fileExt));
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
        }
        try {
            $userId = $this->model->edit($userLoggedIn->getId(), $postData);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('User/account');
            return;
        }

        $this->setMessage($this->lang->t('user_update_account_success', 'Cập nhật thông tin tài khoản thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::vs(0) . "/" . VSRequest::vs(1));
    }


    public function postInfo()
    {
        $this->__checkLogin();
        $postData     = $this->request->post();
        $userLoggedIn = $this->model->getLoggedIn();

       

        

        $condValid = array(
            'name'  => 'required',
            // 'email' => 'required|valid_email',
        );

        

        $postData = $this->validate->run($postData, $condValid);
        $errors   = $this->validate->getErrors($this);

        

        if ($userLoggedIn->getEmail() != VSRequest::post('email') && $this->model->checkExistEmail(VSRequest::post('email'), $userLoggedIn->getEmail())) {
            $errors[] = $this->lang->t('user_register_error_email_duplicated', 'Email này đã được sử dụng.');
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            $this->view->render('User/info');
            return;
        }

       

        // For version 1.1
        if (!isset($postData['first_name']) && !isset($postData['last_name'])) {
            $postData['first_name'] = VSString::getLast($postData['name'], " ");
            $postData['last_name']  = VSString::removeLast($postData['name'], " ");
        }
        
        try {
            $userId = $this->model->edit($userLoggedIn->getId(), $postData);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('User/info');
            return;
        }

        $this->setMessage($this->lang->t('user_update_ship_success', 'Cập nhật thông tin giao hàng thành công.'), $this->lang->t('global_congratulation', 'Xin chúc mừng!'));
        VSRedirect::to(VSRequest::vs(0) . "/" . VSRequest::vs(1));
    }
    public function account()
    {
        $this->__checkLogin();
        $this->view->addNav($this->lang->t('user_index_nav', 'Tài khoản của tôi'), VSRequest::vs(0));
        $this->view->addNav($this->lang->t('user_account_nav', 'Thông tin tài khoản'));
        $this->view->make();
    }

    private function __orderDetail($orderId)
    {
        $userLoggedIn = $this->__checkLogin();
        $orderModel   = VSModel::getInstance()->load('Order');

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



    public function object()
    {
        $userLoggedIn = $this->__checkLogin();
        $object       = VSRequest::vs(2);
        $moduleName   = VSModule::parse($object);
        $listObjects  = $listObjectFiles  = array();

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
        $objectId     = intval(VSRequest::vs(2));
        $object       = array();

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
        $orderId      = intval(VSRequest::vs(2));
        $orderModel   = VSModel::getInstance()->load('Order');

        if ($orderModel->cancel($orderId)) {
            $this->setMessage($this->lang->t('order_cancel_success', 'Hủy đơn hàng thành công.'));
        } else {
            $this->setErrors($this->lang->t('order_cancel_fail', 'Hủy đơn hàng thất bại.'));
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function logout()
    {
        $to = $this->request->get('to');
        $this->model->removeLoggedIn();

        if(!empty($to)) {
            if($to == 'home') VSRedirect::to('');
            VSRedirect::to($to);
        }

        VSRedirect::to(VSRequest::referrer());
    }
}
