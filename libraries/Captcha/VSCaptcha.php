<?php
/**
 * Class VSCaptcha
 */
require_once VS_VENDOR_PATH . 'simple-php-captcha' . DS . 'simple-php-captcha' . PHP_EXT;

class VSCaptcha implements VSInterfaceLibrary
{
    private static $__instance = null;

    public function __construct()
    {
        $this->autoLoader();
    }

    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function autoLoader()
    {
        $vendors = array(
            'simple_php_captcha' => VS_VENDOR_PATH . 'simple-php-captcha' . DS . 'simple-php-captcha' . PHP_EXT,
        );

        spl_autoload_register(function ($name) use ($vendors) {
            if (isset($vendors[$name])) {
                require_once $vendors[$name];
            }

            /*switch ($name) {
        case 'Captcha':
        break;
        }*/
        });
    }

    public static function createCaptcha()
    {
        return simple_php_captcha();
    }
}
