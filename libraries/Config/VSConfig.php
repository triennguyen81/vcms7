<?php
/**
 * Class VSConfig
 */

include CONFIG_LIBS_PATH;

error_reporting(E_ALL ^ E_STRICT);

class VSConfig
{
    private static $__instance = null;

    /**
     * getInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (!isset(self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public static function __callStatic($method, $args)
    {
        if (substr($method, 0, 3) == 'get') {
            $property = strtolower(substr($method, 3));
            try {
                self::$__instance = new ConfigLite(VS_CONFIG_PATH . DS . strtolower($property) . INI_EXT);
                return self::$__instance->get((!empty($args[1]) ? $args[1] : null), $args[0]);
            } catch (Exception $e) {
                return null;
            }
        }
        if (substr($method, 0, 3) == 'set') {
            $property = strtolower(substr($method, 3));
            try {
                self::$__instance = new ConfigLite(VS_CONFIG_PATH . DS . strtolower($property) . INI_EXT);
                self::$__instance->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
                self::$__instance->save();
            } catch (Exception $e) {
                return null;
            }
        }
        self::$__instance = null;

    }

    public static function lang($languages_code, $lang_items_type, $lang_items_group, $lang_items_key, $lang_items_value)
    {
        $type = '';
        switch ($lang_items_type) {
            case 0:
                $type = 'admin';
                break;
            case 2:
                $type = 'public';
            default:
                $type = 'both';
                break;
        }
        $filePath = ucfirst(VS_LANG_PATH . strtolower($languages_code) . '_' . $type . '_' . $lang_items_group . INI_EXT);
        try {
            self::$__instance = new ConfigLite($filePath);
            self::$__instance->set($lang_items_group, $lang_items_key, $lang_items_value);
            self::$__instance->save();
        } catch (Exception $e) {
            return null;
        }
        self::$__instance = null;
    }
}
