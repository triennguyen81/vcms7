<<<<<<< HEAD
<?php
/**
 * Class VSCookie
 */

class VSCookie
{
    public static function get($cookieName = '', $defaultVal = false)
    {
        $cookie = isset($_COOKIE[$cookieName]) ? $_COOKIE[$cookieName] : $defaultVal;

        return $cookie;
    }

    public static function has($cookieName = '')
    {
        $cookie = isset($_COOKIE[$cookieName]) ? true : false;

        return $cookie;
    }

    public static function make($cookieName = '', $cookieValue = '', $mins = 0)
    {
        if ($mins == 0) {
            $mins = 1;
        }

        $mins = time() + ((int) $mins * 60);

        // $urls=parse_url(ROOT_URL);

        setcookie($cookieName, $cookieValue, $mins, '/', $_SERVER['SERVER_NAME']);
    }

    public static function destroy($cookieName = '')
    {
        // $urls=parse_url(ROOT_URL);

        setcookie($cookieName, '', 1, '/', $_SERVER['SERVER_NAME']);
    }
}
=======
<?php
/**
 * Class VSCookie
 */

class VSCookie
{
    public static function get($cookieName = '', $defaultVal = false)
    {
        $cookie = isset($_COOKIE[$cookieName]) ? $_COOKIE[$cookieName] : $defaultVal;

        return $cookie;
    }

    public static function has($cookieName = '')
    {
        $cookie = isset($_COOKIE[$cookieName]) ? true : false;

        return $cookie;
    }

    public static function make($cookieName = '', $cookieValue = '', $mins = 0)
    {
        if ($mins == 0) {
            $mins = 1;
        }

        $mins = time() + ((int) $mins * 60);

        // $urls=parse_url(ROOT_URL);

        setcookie($cookieName, $cookieValue, $mins, '/', $_SERVER['SERVER_NAME']);
    }

    public static function destroy($cookieName = '')
    {
        // $urls=parse_url(ROOT_URL);

        setcookie($cookieName, '', 1, '/', $_SERVER['SERVER_NAME']);
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
