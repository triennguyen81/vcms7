<?php
/**
 * Class VSSession
 * Class to handle PHP session.
 * @category Library
 * @package Session
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen Viet
 * @copyright 2004-2018 VCMS Group
 * @version 1.3
 * @since VCMS 7.0, Session 1.0
 */

class VSSession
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

    private function __construct()
    {}

    /**
     * Check if current point is later than session start in second.
     * Remember that this can be counted in whole PHP process.
     * @param  integer $second
     * @return boolean
     */
    public static function isLaterThanStart($second = 0) {
        $startTime = self::get('session_start_time');
        $currentTime = time();

        return $currentTime - $second > $startTime;
    }

    public static function init()
    {
        self::start();
        $timer = self::get('session_start_time');

        if(empty($timer)) self::set('session_start_time', time());
    }

    /**
     * Get session id.
     * @return string
     */
    public static function id()
    {
        return session_id();
    }

    public static function all()
    {
        return $_SESSION;
    }

    /**
     * Start session.
     */
    public static function start()
    {
        // if no session exist, start the session
        if (self::id() == '') {
            session_start();
        }
    }

    /**
     * Sets a specific value to a specific key of the session
     * @param mixed $key key
     * @param mixed $value value
     */
    public static function set($key, $value)
    {
        if (!is_string($key)) {
            throw new VSException(__METHOD__ . " - Session key must be string");
        }

        $_SESSION[$key] = $value;
    }

    /**
     * Sets a specific value to a specific key of the session
     *
     * @param mixed $key key
     */
    public static function forget($key)
    {
        unset($_SESSION[$key]);
    }

    /**
     * Gets/returns the value of a specific key of the session
     *
     * @param mixed $key Usually a string, right ?
     * @return mixed the key's value or nothing
     */
    public static function get($key)
    {
        if (isset($_SESSION[$key])) {
            $value = $_SESSION[$key];
            // filter the value for XSS vulnerabilities
            return VSFilter::XSSFilter($value);
        }

        return null;
    }

    /**
     * adds a value as a new array element to the key.
     * useful for collecting error messages etc
     *
     * @param mixed $key
     * @param mixed $value
     */
    public static function add($key, $value)
    {
        $_SESSION[$key][] = $value;
    }

    /**
     * deletes the session (= logs the user out)
     */
    public static function destroy()
    {
        session_destroy();
    }
}
