<?php
/**
 * Class VSUserLoginHandler
 * @category Library
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSUserLoginHandler {
    const SESSION_KEY = 'user_login';

    private static $__instance = null;
    private $__data = ['is_error' => false];

    public static function flush() {
        $instance = self::getInstance();
        $instance->__data = [];

        VSSession::forget(self::SESSION_KEY);

        return $instance;
    }

    public static function check($errorMessage = '') {
        $modelUser = VSModel::load('User');
        $user = $modelUser->getLoggedIn();
        if (null !== $user) {
            return $user;
        }

        if (empty($errorMessage)) {
            $errorMessage = $this->lang->t('elearning_require_login', 'Bạn cần phải đăng nhập để xem trang này');
        }

        VSAlert::setError($errorMessage);
        self::set('return', VSRequest::vs());

        if (VSSetting::s('user_use_modal_login', 1)) {
            VSRedirect::to('');
        }

        VSRedirect::to('user/login');
    }

    public static function save() {
        $instance = self::getInstance();

        VSSession::set(self::SESSION_KEY, $instance->__data);

        return $instance;
    }

    public static function hasError() {
        $instance = self::getInstance();

        return $instance->__data['is_error'];
    }

    public static function flagError() {
        $instance = self::getInstance();
        $instance->__data['is_error'] = true;

        self::save();

        return $instance;
    }

    public static function getData() {
        return $instance->__data;
    }

    public static function get($key = '') {
        $instance = self::getInstance();

        return $instance->__data[$key];
    }

    public static function set($key = '', $value = '') {
        $instance = self::getInstance();

        if(empty($key)) return $instance;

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

    public function loadData() {
        $this->__data = $_SESSION[self::SESSION_KEY];
    }

    public static function __toString() {
        return '';
    }

    private function __construct()
    {
        $this->loadData();
    }
}
