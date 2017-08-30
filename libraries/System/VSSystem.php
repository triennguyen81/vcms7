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
    /**
     * Initialize for system.
     */
    public static function init() {
        // Initialize session
        VSSession::start();
        VSEvent::init();
        // Enable VSDebug (tracy)
        VSDebug::enable();
        VSAlert::load();
        // Register some process called when application shutdown
        register_shutdown_function('VSSystem::shutdown');
    }
    /**
     * Just moved from VSString. Didn't decided what to use it for yet.
     */
    public static function ipAddress()
    {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP')) {
            $ipaddress = getenv('HTTP_CLIENT_IP');
        } else if (getenv('HTTP_X_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        } else if (getenv('HTTP_X_FORWARDED')) {
            $ipaddress = getenv('HTTP_X_FORWARDED');
        } else if (getenv('HTTP_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        } else if (getenv('HTTP_FORWARDED')) {
            $ipaddress = getenv('HTTP_FORWARDED');
        } else if (getenv('REMOTE_ADDR')) {
            $ipaddress = getenv('REMOTE_ADDR');
        } else {
            $ipaddress = 'UNKNOWN';
        }

        return $ipaddress;
    }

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
