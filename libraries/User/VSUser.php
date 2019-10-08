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

    public function destroySession() {
        VSSession::forget(self::DATA_KEY.'id');
    }

    public function getSession($key = '') {
        return VSSession::get(self::DATA_KEY.$key);
    }

    public static function saveSession($key = '', $value = '') {
        if(empty($key)) return;

        VSSession::set(self::DATA_KEY.$key, $value);
    }
}
