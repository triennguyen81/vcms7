<?php
/**
 * Class VSSettingBackend
 */

require_once VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT;

class VSSettingBackend extends VSModelBackend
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

        $this->_entity = clone VSEntity::getInstance()->load($this, 'Setting');
    }

    /**
     * [get setting value, auto set new if setting not exists]
     * @param  [string] $key      [key of setting. Key = GroupKey_settingKey]
     * @param  [string] $value    [value of setting]
     * @return [string]           [return value of setting]
     */
    public static function s($key = "", $value = "")
    {
        if (empty($key)) {
            VSDebug::log(__METHOD__ . " - no key specified to get setting: " . __LINE__);
            VSDebug::log("Returning default value: " . $value);
            return $value;
        }

        // $type      = VS_ADMIN ? 0 : 2;
        $key      = preg_replace("/[^a-zA-Z0-9]+/", '_', $key);
        $groupKey = strstr($key, '_', true);
        // $module    = VSRequest::vs(0) ? VSRequest::vs(0) : 'admin';

        // Check if setting exists in array cache
        if (isset(self::$__settings[$groupKey][$key])) {
            return self::$__settings[$groupKey][$key];
        }

        $groupFile = VS_CONFIG_PATH . $groupKey . INI_EXT;

        // Check if the group file not exist
        if (!VSFile::exists($groupFile)) {
            self::$__settings[$groupKey] = new ConfigLite($groupFile);
        }

        // If ConfigLite object not exists
        if (!isset(self::$__settings[$groupKey]) || !self::$__settings[$groupKey] instanceof ConfigLite) {
            self::$__settings[$groupKey] = new ConfigLite($groupFile);
        }

        // Check if setting exists in array cache
        if (isset(self::$__settings[$groupKey][$key])) {
            return self::$__settings[$groupKey][$key];
        }

        $arrColumns  = array('setting_groups_id', 'setting_groups_key', 'setting_groups_name');
        $arrWhere    = array('setting_groups_key' => $groupKey);
        $queryResult = VSSettingGroupBackend::getInstance()->first($arrColumns, $arrWhere);

        // If group key exists in database
        if ($queryResult) {
            $settingGroupId = $queryResult['setting_groups_id'];
        } else {
            $settingGroupId = VSSettingGroupBackend::getInstance()->insert(array(
                'setting_groups_key'  => $groupKey,
                'setting_groups_name' => ucfirst($groupKey),
            ));
        }

        $arrColumns  = array('settings_setting_groups_id', 'settings_module_class', 'settings_value');
        $arrWhere    = array('settings_key' => $key);
        $queryResult = self::getInstance()->first($arrColumns, $arrWhere);

        // If setting key not exists in database
        if (!$queryResult) {
            self::getInstance()->insert(array(
                'settings_setting_groups_id' => $settingGroupId,
                // 'settings_module_class'      => $module,
                // 'settings_type'              => $type,
                'settings_key'               => $key,
                'settings_value'             => $value,
            ));
        }

        // Save setting into file
        self::$__settings[$groupKey]->set(null, $key, $value)->save();

        return $value;
    }

    public function updateCacheFile($key, $value)
    {
        $groupKey = strstr($key, '_', true);

        // Check if setting exists in array cache
        if (isset(self::$__settings[$groupKey][$key])) {
            self::$__settings[$groupKey]->set(null, $key, $value)->save();
            return;
        }

        $groupFile = VS_CONFIG_PATH . $groupKey . INI_EXT;

        // Check if the group file not exist
        if (!VSFile::exists($groupFile)) {
            self::$__settings[$groupKey] = new ConfigLite($groupFile);
        }

        // If ConfigLite object not exists
        if (!isset(self::$__settings[$groupKey]) || !self::$__settings[$groupKey] instanceof ConfigLite) {
            self::$__settings[$groupKey] = new ConfigLite($groupFile);
        }

        self::$__settings[$groupKey]->set(null, $key, $value)->save();
    }

    public function removeCacheFile($key)
    {
        $groupKey  = strstr($key, '_', true);
        $groupFile = VS_CONFIG_PATH . $groupKey . INI_EXT;

        // Check if the group file not exist
        if (!VSFile::exists($groupFile)) {
            self::$__settings[$groupKey] = new ConfigLite($groupFile);
        }

        // If ConfigLite object not exists
        if (!isset(self::$__settings[$groupKey]) || !self::$__settings[$groupKey] instanceof ConfigLite) {
            self::$__settings[$groupKey] = new ConfigLite($groupFile);
        }

        // If setting key exists in file
        if (isset(self::$__settings[$groupKey][$key])) {
            self::$__settings[$groupKey]->remove(null, $key);
            self::$__settings[$groupKey]->save();
        }
    }

    public function getAll($groupId, $fieldsOptimize = 1)
    {
        if (empty($groupId)) {
            return array();
        }

        $arrSelect = array();
        if ($fieldsOptimize) {
            $arrSelect = array(
                'settings_id',
                'settings_field_type',
                'settings_type',
                'settings_key',
                'settings_value',
                'settings_description',
            );
        }

        return $this->get(
            $arrSelect,
            array('settings_setting_groups_id' => $groupId)
        );
    }

    public function changeGroup($groupId, $listSettingIds)
    {
        if (empty($groupId)) {
            return;
        }

        if (empty($listSettingIds) || !is_array($listSettingIds)) {
            return;
        }

        $listSettingIds = array_map('intval', $listSettingIds);

        $sql = 'UPDATE `' . $this->_tableName . '` SET settings_setting_groups_id = ' . $groupId . ' WHERE settings_id IN (' . implode(',', $listSettingIds) . ')';
        // ddd($sql);
        $this->query($sql);
    }
}
