<?php
/**
 * Class VSUserLoginHandler
 * @category Library
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSUserLoginHandler
{
    const SESSION_KEY       = 'user_login';
    const LOGIN_SUCCESS_KEY = 'user_login_success';

    private static $__instance = null;

    private $__data      = ['is_error' => false];
    private $__isSuccess = false;
    private $__user      = null;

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
            $modelUser        = VSModel::load('User');
            $instance->__user = $modelUser->getLoggedIn();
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
        $modelUser = VSModel::load('User');
        $user      = $modelUser->getLoggedIn();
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

    public static function flagError()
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
