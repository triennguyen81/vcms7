<?php
/**
 * Class VSSessionERP
 * @category Library
 * @package Session
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Session 1.0
 */

class VSSessionERP extends VSSession {
    const PREFIX = 'VERP_';

    public static function set($key, $value) {
        parent::set(self::PREFIX.$key, $value);
    }

    public static function get($key) {
        return parent::get(self::PREFIX.$key);
    }
}
