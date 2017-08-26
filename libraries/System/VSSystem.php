<?php
/**
 * Class VSSystem
 * Contain all system or common method.
 * @category Module
 * @package System
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."VSVersion".PHP_EXT;
class VSSystem {
    // Put some system process in this method
    public static function shutdown() {
        VSAlert::save();
    }

    /**
     * Check if a variable is empty.
     * @param  mixed  $var
     * @return boolean
     */
    public static function isEmpty($var = null) {
        return empty($var);
    }

    /**
     * Check variable is null
     * @param  mixed  $var
     * @return boolean
     */
    public static function isNull($var = null) {
        return is_null($var);
    }
}
