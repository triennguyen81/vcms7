<?php
/**
 * Class VSConfig
 */

include CONFIG_LIBS_PATH;

error_reporting(E_ALL ^ E_STRICT);

class VSConfig
{
    private static $__instance = null;
    private static $__configs = array();

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __call($method, $args)
    {
        return self::processCall($method, $args);
    }

    public static function __callStatic($method, $args)
    {
        return self::processCall($method, $args);
    }

    public static function processCall($method, $args) {
        // Added by Tony Nguyen
        $property = strtolower(substr($method, 3));
        $path = VS_CONFIG_PATH . DS . strtolower($property) . INI_EXT;

        if (substr($method, 0, 3) == 'get') {
            try {
                // Added by Tony Nguyen
                return self::load($property,$path)->get((!empty($args[1]) ? $args[1] : null), $args[0]);
            } catch (Exception $e) {
                return null;
            }
        }
        if (substr($method, 0, 3) == 'set') {
            try {
                self::load($property,$path)->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
                self::load($property,$path)->save();
            } catch (Exception $e) {
                return null;
            }
        }
    }

    public static function load($key, $path) {
        if(!isset(self::$__configs[$key])) {
            try {
                self::$__configs[$key] = new ConfigLite($path);
            } catch (Exception $e) {
                VSDebug::log(__CLASS__."::".__FUNCTION__. " - ".$e->getMessage().": ".__LINE__);
                return null;
            }
        }

        return self::$__configs[$key];
    }
}
