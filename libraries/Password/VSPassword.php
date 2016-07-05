<?php
/**
 * Class VSPassword
 */
// Commented by Tony Nguyen, this should be implemented in autoLoader
// require_once VS_VENDOR_PATH . 'password_compat' . DS . 'lib' . DS . 'password' . PHP_EXT;

class VSPassword implements VSInterfaceLibrary
{
    private static $__instance = null;

    /**
     * Autoloader implement. @see VSInterfaceLibrary
     * @author BabyWolf (Tony Nguyen)
     */
    public function autoLoader() {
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

    public function __construct()
    {

    }

    public static function hash($password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        //s(password_verify($password, $hash) . ' ' . $hash);exit;
        return $hash;
    }

    public static function verify($password, $hash)
    {
        /*$hash = substr($hash, 0, 60);
        s(password_verify($password, $hash));
        s(password_get_info($hash));
        exit;*/
        return password_verify($password, $hash);
    }
}
