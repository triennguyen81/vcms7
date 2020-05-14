<?php
/**
 * Class VSCookie
 * @category Library
 * @package Cookie
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCookie
{
    const VS_COOKIE_NAME = 'VSTC'; // Viet Solution Tracking Cookie
    const ARRAY_PREFIX = 'VSA_';

    private static $__secure = false;

    /**
     * Get system cookie value.
     * @return string
     */
    public static function system() {
        return self::get(self::VS_COOKIE_NAME);
    }

    /**
     * Starting system cookie for tracking.
     */
    public static function start() {
        // First get cookie
        $token = self::system();
        if(empty($token)) {
            $token = VSPassword::hash(VSString::random());
        }
        // Set cookie secure with request schema
        self::$__secure = false;

        if(VSString::has(BASE_URL,'https')) {
            self::$__secure = true;
        }

        self::set(self::VS_COOKIE_NAME, $token, 60*24*30);
    }

    /**
     * Retrieve cookie.
     * @param  string $cookieName   - Name of cookie to retrieve.
     * @param  mixed $defaultValue - Default value, if there is no cookie, return this.
     * @return cookie value
     */
    public static function get($cookieName = '')
    {
        if(isset($_COOKIE[self::ARRAY_PREFIX.$cookieName])) return unserialize($_COOKIE[self::ARRAY_PREFIX.$cookieName]);
        if(isset($_COOKIE[$cookieName])) return $_COOKIE[$cookieName];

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
        if(isset($_COOKIE[self::ARRAY_PREFIX.$cookieName])) return true;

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
            $cookieName = self::ARRAY_PREFIX.$cookieName;
        }

        return setcookie($cookieName, $cookieValue, $mins, '/', $_SERVER['SERVER_NAME'], self::$__secure);
    }

    public static function destroyAll() {
        // unset cookies
        if (isset($_SERVER['HTTP_COOKIE'])) {
            $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
            foreach($cookies as $cookie) {
                $parts = explode('=', $cookie);
                $name = trim($parts[0]);
                if($name == 'PHPSESSID') continue;
                setcookie($name, '', time()-1000);
                setcookie($name, '', time()-1000, '/');
                setcookie($name,'',time()-1000,'/',VSString::replace($_SERVER['SERVER_NAME'],'www'));
                setcookie($name,'',time()-1000,'/','.'.$_SERVER['SERVER_NAME']);
            }
        }
    }
    
    /**
     * Destroy a cookie.
     * @param  string $cookieName - Name of cookie to destroy.
     */
    public static function destroy($cookieName = '')
    {
        setcookie($cookieName, '', time()-1000, '/');//, $_SERVER['SERVER_NAME'], self::$__secure);
        setcookie(self::ARRAY_PREFIX.$cookieName, '', time()-1000);//, '/', $_SERVER['SERVER_NAME'], self::$__secure);
    }
}
