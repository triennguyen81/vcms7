<?php
/**
 * Class VSConfig
 */

include CONFIG_LIBS_PATH;

error_reporting(E_ALL ^ E_STRICT);

class VSConfig
{
    private static $instance;

    public static function getInstance()
    {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public static function __callStatic($method, $args)
    {
        if (substr($method, 0, 3) == 'get') {
            $property       = strtolower(substr($method, 3));
            self::$instance = new ConfigLite(VS_CONFIG_PATH . DS . strtolower($property) . '.ini');
            return self::$instance->get(null, $args[0]);
        }
    }

}
