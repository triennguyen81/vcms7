<?php
/**
 * Class VSConfig
 */

include CONFIG_LITE_PATH;

error_reporting(E_ALL ^ E_STRICT);

class VSConfig
{
    private static $instance;

    public static function getInstance()
    {
        if (!isset(self::$instance)) {
            self::$instance = new ConfigLite(VS_CONFIG_DB_FILE);
        }

        return self::$instance;
    }

    public static function get($key)
    {
        return self::getInstance()->get(null, $key);
    }
}
