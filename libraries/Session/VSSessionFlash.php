<?php
/**
 * VSSessionFlash class
 */

class VSSessionFlash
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

    /**
     * Set
     * @param string $name
     * @param string $value
     */
    public static function set($name, $value)
    {
        $msg                              = serialize($value);
        $_SESSION['flash_message'][$name] = $msg;
    }

    /**
     * Get
     * @param  string $name
     * @param  string $default
     * @return string
     */
    public static function get($name, $default = null)
    {
        if (!isset($_SESSION['flash_message'][$name])) {
            return null;
        }

        $msg = unserialize($_SESSION['flash_message'][$name]);
        if ($msg == "") {
            return null;
        }

        unset($_SESSION['flash_message'][$name]); // remove the session after being retrieve
        return $msg;
    }

    /**
     * has
     * @param  string  $name
     * @return boolean
     */
    public static function has($name)
    {
        if (!$_SESSION['flash_message'][$name]) {
            return false;
        }
        return true;
    }
}
