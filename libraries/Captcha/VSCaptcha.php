<?php
/**
 * Class VSCaptcha
 */
require_once VS_VENDOR_PATH . 'simple-php-captcha' . DS . 'simple-php-captcha' . PHP_EXT;

class VSCaptcha
{
    private static $__instance = null;

    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public static function createCaptcha()
    {
        return simple_php_captcha();
    }
}
