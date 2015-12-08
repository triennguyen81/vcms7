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
            s($method);
            d($args);
            return self::$instance->get((!empty($args[1]) && $args[1] != '' ? $args[1] : null), $args[0]);
        }
        if (substr($method, 0, 3) == 'set') {
            $property       = strtolower(substr($method, 3));
            self::$instance = new ConfigLite(VS_CONFIG_PATH . DS . strtolower($property) . '.ini');
            self::$instance->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
            try {
                self::$instance->save();
            } catch (Config_Lite_Exception $e) {
                echo "\n", 'Exception Message: ', $e->getMessage();
            }
        }
    }

}
