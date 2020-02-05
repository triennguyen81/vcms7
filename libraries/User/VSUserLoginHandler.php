<?php
/**
 * Class VSUserLoginHandler
 * Handling data and state of login process.
 * @category Library
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSUserLoginHandler
{
    private static $__instance = null;

    /**
     * Key to store session of login data
     */
    const SESSION_KEY       = 'user_login';

    /**
     * Key to store login state of user success or not
     */
    const LOGIN_SUCCESS_KEY = 'user_login_success';

    /**
     * Input login data from user
     *
     * @var array
     */
    private $__data      = ['is_error' => false];

    /**
     * Flag success login state
     *
     * @var boolean
     */
    private $__isSuccess = false;

    /**
     * Login user entity
     *
     * @var VSUserEntity|null
     */
    private $__user      = null;

    /**
     * Create user login session.
     *
     * @param integer $userId
     * @param boolean $remember Flag to save login by cookie or session
     * @return bool
     * @throws VSException
     */
    public static function createLogin($userId = 0, $remember = false):bool
    {
        if (empty($userId)) {
            throw new VSException('Không xác định được id tài khoản', 'user_id_empty');
        }

        // Login by session, not remember login
        if (false === $remember) {
            VSUser::saveSession('id', $userId);
            VSUser::destroyCookie('remember');

            return true;
        }

        
        VSUser::saveCookie('id', $userId);
        VSUser::saveCookie('remember', true);
        
        return true;
    }

    public static function removeLoggedIn() {
        VSUser::destroySession();
        VSUser::destroyCookie();
    }

    /**
     * Get logged in user entity
     *
     * @return VSUserEntity|null
     */
    public static function getLoggedIn():?VSUserEntity {
        // Check if remember have been flagged
        // If not get admin login from session
        $remember = VSUser::getCookie('remember');
        if (!empty($remember)) {
            $userId = VSUser::getCookie('id');
            // $token   = VSCookie::get('admin_login_token');
        } else {
            $userId = VSUser::getSession('id');
            // $token   = VSSession::get('admin_login_token');
        }

        if (empty($userId)) {
            return null;
        }

        try {
            $modelUser = VSModel::load('User');
            return $modelUser->getItem($userId);
        } catch (VSException $e) {
            VSUser::destroyCookie();
            return null;
        }
    }

    public static function getUser()
    {
        $instance = self::getInstance();

        if (null === $instance->__user) {
            $modelUser        = VSModel::load('User');
            $instance->__user = $modelUser->getLoggedIn();
        }

        return $instance->__user;
    }

    public static function isLoggedIn()
    {
        $instance = self::getInstance();

        if (null === $instance->__user) {
            $instance->__user = self::getLoggedIn();
        }

        return null !== $instance->__user;
    }

    public static function setUser(VSUserEntity $user)
    {
        $instance         = self::getInstance();
        $instance->__user = $user;

        return $instance;
    }

    public static function flush()
    {
        $instance         = self::getInstance();
        $instance->__data = [];

        VSSession::forget(self::SESSION_KEY);

        return $instance;
    }

    public static function check($errorMessage = '', $throwError = false)
    {
        $user = self::getLoggedIn();
        if (null !== $user) {
            return $user;
        }

        if (empty($errorMessage)) {
            $lang = VSLanguagePublic::getInstance();
            $errorMessage = $lang->t('elearning_require_login', 'Bạn cần phải đăng nhập để xem trang này');
        }

        if(true === $throwError) {
            throw new VSException($errorMessage);
        }

        VSAlert::setError($errorMessage);
        self::set('return', VSRequest::vs());

        if (VSSetting::s('user_use_modal_login', 1)) {
            VSRedirect::to('');
        }

        VSRedirect::to('user/login');
    }

    public static function save()
    {
        $instance = self::getInstance();

        VSSession::set(self::SESSION_KEY, $instance->__data);

        return $instance;
    }

    public static function hasError()
    {
        $instance = self::getInstance();

        return $instance->__data['is_error'];
    }

    public static function removeSuccessState()
    {
        VSSession::forget(self::LOGIN_SUCCESS_KEY);
    }

    public static function isSuccess()
    {
        $instance = self::getInstance();
        return true === $instance->__isSuccess;
    }

    public static function flagSuccess()
    {
        $instance              = self::getInstance();
        $instance->__isSuccess = true;
        VSSession::set(self::LOGIN_SUCCESS_KEY, true);

        return $instance;
    }

    /**
     * Flag error state of login proccess.
     *
     * @return self
     */
    public static function flagError():self
    {
        $instance                     = self::getInstance();
        $instance->__data['is_error'] = true;

        self::save();

        return $instance;
    }

    public static function getData()
    {
        return $instance->__data;
    }

    public static function get($key = '')
    {
        $instance = self::getInstance();

        return $instance->__data[$key];
    }

    public static function set($key = '', $value = '')
    {
        $instance = self::getInstance();

        if (empty($key)) {
            return $instance;
        }

        $instance->__data[$key] = $value;
        self::save();

        return $instance;
    }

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

    public function loadData()
    {
        $this->__data      = VSSession::get(self::SESSION_KEY);
        $this->__isSuccess = VSSession::get(self::LOGIN_SUCCESS_KEY);
    }

    public static function __toString()
    {
        return '';
    }

    private function __construct()
    {
        $this->loadData();
    }
}
