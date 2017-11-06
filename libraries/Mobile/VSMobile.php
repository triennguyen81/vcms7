<?php
/**
 * Class VSMobile
 * @version   1.0
 */

require_once VS_VENDOR_PATH . 'Mobile' . DS . 'Mobile_Detect' . PHP_EXT;

class VSMobile
{
    private static $__instance = null;
    private static $__detect   = null;

    public function __construct()
    {
        if (self::$__detect === null) {
            self::$__detect = new Mobile_Detect();
        }
    }

    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function checkMobile()
    {
        if (self::$__detect->isMobile()) {
            return true;
        }

        return false;
    }

    public function checkTable()
    {
        if (self::$__detect->isTable()) {
            return true;
        }

        return false;
    }
}
