<?php
/**
 * Class VSCookie
 * @category Library
 * @package Cookie
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCookie
{
    /**
     * Retrieve cookie.
     * @param  string $cookieName   - Name of cookie to retrieve.
     * @param  mixed $defaultValue - Default value, if there is no cookie, return this.
     * @return cookie value
     */
    public static function get($cookieName = '')
    {
        if(isset($_COOKIE[$cookieName])) return $_COOKIE[$cookieName];
        if(isset($_COOKIE['VSA_'.$cookieName])) return unserialize($_COOKIE['VSA_'.$cookieName]);

        return null;
    }

    /**
     * Check if a cookie exist.
     * @param  string  $cookieName - Name of cookie.
     * @return boolean
     */
    public static function has($cookieName = '')
    {
        if(isset($_COOKIE[$cookieName])) return true;
        if(isset($_COOKIE['VSA_'.$cookieName])) return true;

        return false;
    }

    /**
     * Set cookie.
     * @param  string  $cookieName  - Cookie name.
     * @param  string  $cookieValue - Cookie value.
     * @param  integer $mins        - Minutes to expire.
     */
    public static function set($cookieName = '', $cookieValue = '', $mins = 0)
    {
        if ($mins == 0) {
            $mins = 1;
        }

        $mins = time() + ((int) $mins * 60);
        // Check if value is array
        if(is_array($cookieValue)) {
            $cookieValue = serialize($cookieValue);
            $cookieName = "VSA_".$cookieName;
        }

        return setcookie($cookieName, $cookieValue, $mins, '/', $_SERVER['SERVER_NAME']);
    }

    /**
     * Destroy a cookie.
     * @param  string $cookieName - Name of cookie to destroy.
     */
    public static function destroy($cookieName = '')
    {
        setcookie($cookieName, '', 1, '/', $_SERVER['SERVER_NAME']);
        setcookie("VSA_".$cookieName, '', 1, '/', $_SERVER['SERVER_NAME']);
    }
}
