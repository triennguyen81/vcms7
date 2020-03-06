<?php
/**
 * Class VSUser
 * @category Library
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.3
 */

class VSUser {
    const DATA_KEY = 'user_';
    const COOKIE_LIFE_TIME = 43200; // One month

    public static function destroyCookie() {
        VSCookie::destroy(self::DATA_KEY.'id');
        VSCookie::destroy(self::DATA_KEY.'remember');
    }

    public static function getCookie($key = '') {
        return VSCookie::get(self::DATA_KEY.$key);
    }

    public static function saveCookie($key = '', $value = '') {
        VSCookie::set(self::DATA_KEY.$key, $value, self::COOKIE_LIFE_TIME);
    }

    public static function destroySession() {
        VSSession::forget(self::DATA_KEY.'id');
    }

    public static function getSession($key = '') {
        return VSSession::get(self::DATA_KEY.$key);
    }

    public static function saveSession($key = '', $value = '') {
        if(empty($key)) return;

        VSSession::set(self::DATA_KEY.$key, $value);
    }
}
