<?php
/**
 * Class VSCollection
 */
require_once VS_VENDOR_PATH . 'funct' . DS . 'src' . DS . 'Collection' . PHP_EXT;

class VSCollection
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
}
