<?php
/**
 * Class VSSettingBackend
 */

require_once VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT;

class VSSettingBackend extends VSModel
{
    protected $_tableName      = TABLE_PREFIX . 'settings';
    protected $_primaryKey     = 'settings_id';
    private static $__settings = array();
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (self::$__instance === null) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * [take get setting value, auto set new if setting not exists]
     * @param  [string] $groupKey [key of setting group]
     * @param  [string] $key      [key of setting. if key not contain prefix global_ then it auto join module_ to key, otherwise it auto remove global_ and set module is global]
     * @param  [string] $value    [value of setting]
     * @param  [string] $module   [module class name, auto get follow by current module]
     * @return [string]           [return value of setting]
     */
    public static function take($groupKey, $key, $value, $module = '')
    {
        if (empty($groupKey)) {
            throw new Exception(__METHOD__ . ': Setting group key is empty.');
        }

        if (empty($key)) {
            throw new Exception(__METHOD__ . ': Setting key is empty.');
        }

        if (empty($value)) {
            throw new Exception(__METHOD__ . ': Setting value is empty.');
        }

        $type = VS_ADMIN ? 0 : 2;

        // get follow by current module
        if (empty($module)) {
            $module   = VSRequest::vs(0) ? VSRequest::vs(0) : 'admin';
            $firstKey = strstr($key, '_', true);

            if ($firstKey == 'global') {
                $key    = substr($key, strpos($key, '_') + 1);
                $module = $firstKey;
                $type   = 1;
            } else {
                $key = $module . '_' . $key;
            }
        }

        $moduleFile   = VS_CONFIG_PATH . $module . INI_EXT;
        $groupLabel   = 'Setting group';
        $settingLabel = 'Settings';

        // Check if the module file not exist
        if (!VSFile::exists($moduleFile)) {
            self::$__settings[$module] = new ConfigLite($moduleFile);
        }

        if (array_key_exists($module, self::$__settings) && self::$__settings[$module] instanceof ConfigLite) {
            // Check if setting key exists in file
            if (self::$__settings[$module]->has('Settings', $key)) {
                return self::$__settings[$module][$settingLabel][$key];
            }

            // Check if group key not exists in file
            if (self::$__settings[$module]->has($groupLabel, $groupKey)) {
                $settingGroupId = self::$__settings[$module]->get($groupLabel, $groupKey);
            } else {
                $arrColumns  = array('setting_groups_id', 'setting_groups_key', 'setting_groups_name');
                $arrWhere    = array('setting_groups_key' => $groupKey);
                $queryResult = VSSettingGroupBackend::getInstance()->first($arrColumns, $arrWhere);

                // If group key not exists in database
                if (!$queryResult) {
                    $settingGroupId = VSSettingGroupBackend::getInstance()->insert(array('setting_groups_key' => $groupKey));
                }
            }

            $arrColumns  = array('settings_setting_groups_id', 'settings_module_class', 'settings_value');
            $arrWhere    = array('settings_key' => $key);
            $queryResult = self::getInstance()->first($arrColumns, $arrWhere);

            // If setting key not exists in database
            if (!$queryResult) {
                self::getInstance()->insert(array(
                    'settings_setting_groups_id' => $settingGroupId,
                    'settings_module_class'      => $module,
                    'settings_type'              => $type,
                    'settings_key'               => $key,
                    'settings_value'             => $value,
                ));
            }

            self::$__settings[$module]->set($groupLabel, $groupKey, $settingGroupId)->set($settingLabel, $key, $value)->save();

            return self::$__settings[$module][$settingLabel][$key];
        } else {
            self::$__settings[$module] = new ConfigLite($moduleFile);
        }

    }

    /*public static function processCall($method, $args) {
// Added by Tony Nguyen
$property = strtolower(substr($method, 3));
$path     = VS_SETTINGS_CACHE_PATH . strtolower($property) . INI_EXT;

if (substr($method, 0, 3) == 'get') {
try {
// Added by Tony Nguyen
return self::load($property, $path)->get((!empty($args[1]) ? $args[1] : null), $args[0]);
} catch (Exception $e) {
return null;
}
}
if (substr($method, 0, 3) == 'set') {
try {
self::load($property, $path)->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
self::load($property, $path)->save();
} catch (Exception $e) {
return null;
}
}
}

public static function load($key, $path) {
if (!isset(self::$__settings[$key])) {
try {
self::$__settings[$key] = new ConfigLite($path);
} catch (Exception $e) {
VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - " . $e->getMessage() . ": " . __LINE__);
return null;
}
}

return self::$__settings[$key];
 */
}
