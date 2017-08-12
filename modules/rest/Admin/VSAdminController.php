<?php

class VSAdminController extends VSControllerPublic
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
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
        $this->validate = VSValidate::getInstance();
    }

    private function __login($email, $password)
    {
        $model = VSModel::getInstance()->load("Admin");
        // Admin login
        $admin = $model->getByEmail($email);
        if (empty($admin)) {
            throw new VSException("Admin với email mà bạn cung cấp không tồn tại!", 'admin_email_not_exist');
        }
        if (empty($admin->getStatus())) {
            throw new VSException("Admin này đã bị khóa, bạn vui lòng liên hệ với quản trị viên!", 'admin_has_block');
        }

        $failedLoginModel = VSModel::getInstance()->load($model, 'VSFailedLoginModel');
        $lastFailedLogin  = $failedLoginModel->getLast($admin->getId());
        if (!empty($lastFailedLogin)) {
            $lockUntil   = strtotime($lastFailedLogin->getLockUntil());
            $currentTime = time();
            if ($lockUntil > $currentTime) {
                // Add more failed login
                $failedLoginModel->save($admin->getId(), $lockUntil);
                $timeLeft = ceil(($lockUntil - $currentTime) / 60); // in minute
                throw new VSException(
                    "Tài khoản của bạn đang bị khoá. Vui lòng thử lại trong vòng %d phút",
                    'admin_locked',
                    $timeLeft
                );
            }
        }

        if (!VSPassword::verify($password, $admin->getPassword())) {
            $failedLoginModel->save($admin->getId());
            throw new VSException("Mật khẩu không đúng. Vui lòng thử lại!", "admin_password_incorrect");
        }

        $failedLoginModel->removeByAdminId($admin->getId());

        return $admin;
    }

    public function login()
    {
        $result = array(
            'status'  => false,
            'code'    => 201, // Basic validation fail
            'log'     => "Basic validation fail",
            'message' => "Validation fail",
        );

        $data = $this->validate->run($this->request->get(), array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
            'secure'   => 'required',
        ));

        if ($data === false) {
            return $result;
        }

        $secure = sha1(md5($PASS . 'vs@2014(^!^)'));
        if ($secure !== $this->request->get('secure')) {
            $result['code'] = 202; // Invalid secure
            $result['log']  = "Wrong secure code";
            return $result;
        }

        $email    = $this->request->get('email');
        $password = $this->request->get('password');

        try {
            // If login successfully
            $admin = $this->__login($email, $password);

            $result['status']  = true;
            $result['code']    = 200;
            $result['message'] = $result['log'] = "Login successfully";
             $result['data']    = array(
                'id'         => $admin->getId(),
                'first_name' => $admin->getFirstName(),
                'last_name'  => $admin->getLastName(),
                'user_avatar' => $admin->getUserAvatar(),
                'email'      => $admin->getEmail(),
            );
        } catch (VSException $e) {
            $result['code'] = 203; // Login fail
            $result['log']  = $e->message();
        }

        return $result;
    }

    public function postLogin()
    {
        $result = array(
            'status'  => false,
            'code'    => 201, // Basic validation fail
            'log'     => "Basic validation fail",
            'message' => "Validation fail",
        );

        $data = $this->validate->run($this->request->post(), array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
            'secure'   => 'required',
        ));

        if ($data === false) {
            return $result;
        }

        $secure = sha1(md5($data['password'] . 'vs@2014(^!^)'));
        if ($secure !== $this->request->post('secure')) {
            $result['code'] = 202; // Invalid secure
            $result['log']  = "Wrong secure code";
            return $result;
        }

        $email    = $this->request->post('email');
        $password = $this->request->post('password');

        try {
            // If login successfully
            $admin = $this->__login($email, $password);

            $result['status']  = true;
            $result['code']    = 200;
            $result['message'] = $result['log'] = "Login successfully";
            $result['data']    = array(
                'id'         => $admin->getId(),
                'first_name' => $admin->getFirstName(),
                'last_name'  => $admin->getLastName(),
                'avatar'     => $admin->getAvatar(),
                'email'      => $admin->getEmail(),
            );

            // ddd($admin->getUserAvatar());
        } catch (VSException $e) {
            $result['code'] = 203; // Login fail
            $result['log']  = $e->message();
        }

        return $result;
    }
}
