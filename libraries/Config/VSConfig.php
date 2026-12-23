<?php
/**
 * Class VSConfig
 * @category Library
 * @package Config
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

require_once VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT;

class VSConfig
{
    private static $__instance = null;
    private static $__configs  = [];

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

    public static function destroy()
    {
        self::$__instance = null;
    }

    public function __call($method, $args)
    {
        return self::processCall($method, $args);
    }

    public static function __callStatic($method, $args)
    {
        return self::processCall($method, $args);
    }

    public static function processCall($method, $args)
    {
        // Added by Tony Nguyen
        $property = strtolower(substr($method, 3));
        $path     = VS_CONFIG_PATH . strtolower($property) . INI_EXT;

        if (!file_exists($path)) {
            if (substr($method, 0, 3) === 'set') {
                file_put_contents($path, '');
            } else {
                die('Database configuration is not found. This VCMS may not be finished installing.');
            }
        }

        if (substr($method, 0, 3) == 'get') {
            try {
                // Added by Tony Nguyen
                return self::load($property, $path)->get((!empty($args[1]) ? $args[1] : null), $args[0]);
            } catch (VSException $e) {
                throw $e;
            } catch (VSException $e) {
                throw new VSException(__METHOD__ . $e->message());
            }
        }

        if (substr($method, 0, 3) == 'set') {
            try {
                self::load($property, $path)->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1])->save();
            } catch (VSException $e) {
                throw $e;
            } catch (Exception $e) {
                throw new VSException(__METHOD__ . $e->getMessage());
            }
        }
    }

    public static function load($key, $path)
    {
        if (!isset(self::$__configs[$key])) {
            try {
                self::$__configs[$key] = new ConfigLite($path);
            } catch (Exception $e) {
                // Catch the loading exception
                throw new VSException(__METHOD__ . $e->getMessage());
            }
        }

        return self::$__configs[$key];
    }
}
