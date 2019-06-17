<?php
/**
 * Class VSSessionFlash
 * Same as VSSession but just one time retrieve.
 * @see VSSession
 * @category Library
 * @package Session
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen Viet
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSessionFlash extends VSSession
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
     * Get value of session and destroy it in session.
     * @param  string $name - Name of session.
     * @return mixed       - Value stored in session.
     */
    public static function get($name)
    {
        $value = parent::get($name);
        self::forget($name);

        return $value;
    }

    /**
     * Check if session key existed.
     * @param  string  $name - Name of session to check.
     * @return boolean       - Checking result.
     */
    public static function has($name)
    {
        if (!parent::get($name)) {
            return false;
        }
        return true;
    }
}
