<?php
/**
 * Class VSCart
 */

class VSCart
{
    private static $__instance = null;
    const CART                 = 'cart';

    /**
     * getInstance
     * @return $instance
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
        self::set();
    }

    public static function get()
    {
        if (VSSession::get(self::CART)) {
            return VSSession::get(self::CART);
        }

        VSSession::set(self::CART, array());
        return array();
    }

    public static function set($var = array())
    {
        VSSession::set(self::CART, $var);
    }

    public static function delete()
    {
        if (VSSession::get(self::CART)) {
            return VSSession::forget(self::CART);
        }
    }
}
