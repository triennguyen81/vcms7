<?php
/**
 * Class VSConfig
 */

include CONFIG_LIBS_PATH;

error_reporting(E_ALL ^ E_STRICT);

class VSConfig
{
    private static $__instance = null;
    private static $__configs  = array();

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public static function __callStatic($method, $args)
    {
        // Added by Tony Nguyen
        $property = strtolower(substr($method, 3));
        $path     = VS_CONFIG_PATH . DS . strtolower($property) . INI_EXT;

        if (substr($method, 0, 3) == 'get') {
            //$property = strtolower(substr($method, 3));
            try {
                // Added by Tony Nguyen
                return self::load($property, $path)->get((!empty($args[1]) ? $args[1] : null), $args[0]);
                //self::$__instance = new ConfigLite(VS_CONFIG_PATH . DS . strtolower($property) . INI_EXT);
                //return self::$__instance->get((!empty($args[1]) ? $args[1] : null), $args[0]);
            } catch (Exception $e) {
                return null;
            }
        }
        if (substr($method, 0, 3) == 'set') {
            //$property = strtolower(substr($method, 3));
            try {
                self::load($property, $path)->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
                self::load($property, $path)->save();
                // self::$__instance = new ConfigLite(VS_CONFIG_PATH . DS . strtolower($property) . INI_EXT);
                // self::$__instance->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
                // self::$__instance->save();
            } catch (Exception $e) {
                return null;
            }
        }
        // self::$__instance = null;

    }

    public static function load($key, $path)
    {
        if (!isset(self::$__configs[$key])) {
            try {
                self::$__configs[$key] = new ConfigLite($path);
            } catch (Exception $e) {
                VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - " . $e->getMessage() . ": " . __LINE__);
                return null;
            }
        }

        return self::$__configs[$key];
    }

    public static function setLang($languages_code, $lang_items_type, $lang_items_group, $lang_items_key, $lang_items_value)
    {
        $type = 'admin';
        if ($lang_items_type) {
            $type = 'public';
        }

        $configKey = $languages_code . $lang_items_type . $lang_items_group;

        // Check if the languages code folder exist
        $langFolderPath = VS_LANG_PATH . $type . DS . strtolower($languages_code);
        if (!VSFile::exists($langFolderPath)) {
            VSDir::create($langFolderPath);
        }

        $filePath = $langFolderPath . DS . $lang_items_group . INI_EXT;
        try {
            self::load($configKey, $filePath)->setString(null, $lang_items_key, $lang_items_value);
            self::load($configKey, $filePath)->save();
            //self::$__instance = new ConfigLite($filePath);
            //self::$__instance->set($lang_items_group, $lang_items_key, $lang_items_value);
            //self::$__instance->save();
        } catch (Exception $e) {
            return null;
        }
        //self::$__instance = null;
    }

    public static function getLang($languages_code, $lang_items_type, $lang_items_group, $lang_items_key)
    {
        $type = 'admin';
        if ($lang_items_type) {
            $type = 'public';
        }

        $configKey = $languages_code . "_" . $lang_items_type . "_" . $lang_items_group;

        $filePath = VS_LANG_PATH . $type . DS . strtolower($languages_code) . DS . $lang_items_group . INI_EXT;

        try {
            return self::load($configKey, $filePath)->getString(null, $lang_items_key);
            //self::$__instance = new ConfigLite($filePath);
            //return self::$__instance->get(null, $lang_items_key);
        } catch (Exception $e) {
            return null;
        }
    }
}
