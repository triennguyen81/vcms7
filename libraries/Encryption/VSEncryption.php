<?php
/**
 * Class VSEncryption
 */
require_once VS_VENDOR_PATH . 'phpcrypt' . DS . 'phpCrypt' . PHP_EXT;
use PHP_Crypt\PHP_Crypt as PHP_Crypt;

class VSEncryption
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

    }

    /**
     * Encrypt
     * @param  string $string
     * @param  string $key
     */
    public static function encrypt($string = '', $key = '')
    {
        $crypt = new PHP_Crypt($key);

        $result = $crypt->encrypt($string);

        return ($result);
    }
}
