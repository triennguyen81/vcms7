<?php
/**
 * Class VSCaptcha
 * @category Library
 * @package Captcha
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.3
 */
require_once VS_VENDOR_PATH . 'captcha' . DS . 'simple-php-captcha' . PHP_EXT;

class VSCaptcha
{
    private static $__instance = null;
    private static $__captcha = null;

    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Verify an input captcha.
     * If captcha is not enabled in /config/site.constants.php, always return true.
     * @param  string $code - Captcha code.
     * @return boolean
     */
    public static function verify($code = '') {
        if(!CAPTCHA) return true;

        $captchaData = VSSession::get('captcha');
        if($code == $captchaData['code']) return true;

        return false;
    }

    /**
     * Create captcha.
     * @return VSCaptchaEntity
     */
    public static function create()
    {
        if(self::$__captcha instanceof VSCaptchaEntity) return self::$__captcha;

        $captchaData = simple_php_captcha();
        VSSession::set('captcha', $captchaData);

        self::$__captcha = new VSCaptchaEntity($captchaData);

        return self::$__captcha;
    }
}
