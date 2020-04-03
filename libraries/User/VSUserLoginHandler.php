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
    const SESSION_KEY = 'user_login';

    /**
     * Input login data from user
     *
     * @var array
     */
    private $__data = [
        'is_error' => null,
        'is_success' => null,
    ];

    /**
     * Login user entity
     *
     * @var VSUserEntity|null
     */
    private $__user = null;

    /**
     * Create user login session.
     *
     * @param integer $userId
     * @param boolean $remember Flag to save login by cookie or session
     * @return bool
     * @throws VSException
     */
    public static function createLogin($userId = 0, $remember = false): bool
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

    /**
     * Remove logged in state, clear all cookie and session.
     *
     * @return self
     */
    public static function removeLoggedIn():self
    {
        VSUser::destroySession();
        VSUser::destroyCookie();

        return self::getInstance();
    }

    /**
     * Get logged in user entity
     *
     * @return VSUserEntity|null
     */
    public static function getLoggedIn(): ?VSUserEntity
    {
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

    /**
     * Get the logged in user
     *
     * @return VSUserEntity|null
     */
    public static function getUser():?VSUserEntity
    {
        $instance = self::getInstance();

        if (null === $instance->__user) {
            $modelUser = VSModel::load('User');
            $instance->__user = $modelUser->getLoggedIn();
        }

        return $instance->__user;
    }

    /**
     * Check if user is logged in
     *
     * @return boolean
     */
    public static function isLoggedIn():bool
    {
        $instance = self::getInstance();

        if (null === $instance->__user) {
            $instance->__user = self::getLoggedIn();
        }

        return null !== $instance->__user;
    }

    /**
     * Set logged in user entity.
     *
     * @param VSUserEntity $user
     * @return self
     */
    public static function setUser(VSUserEntity $user):self
    {
        $instance = self::getInstance();
        $instance->__user = $user;

        return $instance;
    }

    /**
     * Flush all login error state
     *
     * @return void
     */
    public static function flush()
    {
        $instance = self::getInstance();
        $instance->__data = [];

        VSSession::forget(self::SESSION_KEY);

        return $instance;
    }

    /**
     * Check if user logged in.
     *
     * @param string $errorMessage - Custom error message.
     * @param boolean $throwError - throw VSException or not.
     * @return VSUserEntity|null
     */
    public static function check($errorMessage = '', $throwError = false):?VSUserEntity
    {
        $user = self::getLoggedIn();
        if (null !== $user) {
            return $user;
        }

        if (empty($errorMessage)) {
            $lang = VSLanguagePublic::getInstance();
            $errorMessage = $lang->t('elearning_require_login', 'Bạn cần phải đăng nhập để xem trang này');
        }

        if (true === $throwError) {
            throw new VSException($errorMessage);
        }

        VSAlert::setError($errorMessage);
        self::set('return', VSRequest::vs());

        if (VSSetting::s('user_use_modal_login', 1)) {
            VSRedirect::to('');
        }

        VSRedirect::to('user/login');
    }

    /**
     * Save all data to session.
     *
     * @return self
     */
    public static function save():self
    {
        $instance = self::getInstance();

        VSSession::set(self::SESSION_KEY, $instance->__data);

        return $instance;
    }

    /**
     * Check if there is error state.
     *
     * @return boolean
     */
    public static function hasError():bool
    {
        $instance = self::getInstance();

        return true === $instance->__data['is_error'];
    }

    /**
     * Remove success state.
     *
     * @return self
     */
    public static function removeSuccessState(): self
    {
        $instance = self::getInstance();
        $instance->__data['is_success'] = null;
        self::save();

        return $instance;
    }

    /**
     * Check if login is success.
     *
     * @return boolean
     */
    public static function isSuccess(): bool
    {
        $instance = self::getInstance();
        return true === $instance->__data['is_success'];
    }

    /**
     * Flag success state.
     *
     * @return self
     */
    public static function flagSuccess(): self
    {
        $instance = self::getInstance();
        // Error and login data should be empty
        self::flush();

        $instance->__data['is_error'] = false;
        $instance->__data['is_success'] = true;
        self::save();

        return $instance;
    }

    /**
     * Flag error state of login proccess.
     *
     * @return self
     */
    public static function flagError(): self
    {
        $instance = self::getInstance();
        $instance->__data['is_error'] = true;
        $instance->__data['is_success'] = false;
        
        self::save();

        return $instance;
    }

    /**
     * Get all register data or by specifed key.
     *
     * @return mixed
     */
    public static function getData($key = '')
    {
        $instance = self::getInstance();

        if(empty($key)) return $instance->__data['data'];

        return $instance->__data['data'][$key];
    }

    /**
     * Set login input data
     *
     * @param string $key
     * @param string $value
     * @return self
     */
    public static function setData($key = '', $value = ''):self {
        $instance = self::getInstance();

        if (empty($key)) {
            return $instance;
        }

        $instance->__data['data'][$key] = $value;
        self::save();

        return $instance;
    }

    /**
     * Retrieve register data by specified key.
     *
     * @param string $key
     * @return mixed
     */
    public static function get($key = '')
    {
        $instance = self::getInstance();

        return $instance->__data[$key];
    }

    /**
     * Set register data by specified key.
     *
     * @param string $key
     * @param string $value
     * @return self
     */
    public static function set($key = '', $value = ''): self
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
        $this->__data = VSSession::get(self::SESSION_KEY);
    }

    public function __toString()
    {
        return '';
    }

    private function __construct()
    {
        $this->loadData();
    }
}
