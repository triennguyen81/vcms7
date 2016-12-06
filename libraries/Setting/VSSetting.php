<?php
/**
 * Class VSSetting
 * @category Module
 * @package Setting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT;

class VSSetting extends VSModelBackend
{
    protected $_tableName         = TABLE_PREFIX . 'settings';
    protected $_primaryKey        = 'settings_id';
    protected $_fieldPrefix       = 'settings_';
    private static $__settings    = array();
    private static $__instance    = null;
    private static $__settingPath = VS_CONFIG_PATH . 'setting' . DS;
    const TYPE_ROOT               = 1;
    const TYPE_ADMIN              = 2;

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

        $this->_entity = VSEntity::getInstance()->load($this);

        // create folder for setting cache
        VSDir::make(self::$__settingPath);
    }

    public function checkKeyExist($key)
    {
        return $this->first(array('settings_id'), array('settings_key' => $key));
    }

    public function findById($id)
    {
        return $this->find($id);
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
            return $value;
        }

        // $type      = VS_ADMIN ? 0 : 2;
        $key      = VSString::filterDataKey($key);
        $groupKey = strstr($key, '_', true);
        // $module    = VSRequest::vs(0) ? VSRequest::vs(0) : 'admin';

        if(empty($groupKey)) {ddd($key);
            throw new VSException(__METHOD__." - Group key is empty");
        }

        // Check if setting exists in array cache
        if (isset(self::$__settings[$groupKey][$key])) {
            return self::$__settings[$groupKey][$key];
        }

        $groupFile = self::$__settingPath . $groupKey . INI_EXT;

        // Check if the group file not exist
        if (is_file($groupFile) && file_exists($groupFile)) {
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
        $queryResult = VSSettingGroup::getInstance()->first($arrColumns, $arrWhere);

        // If group key exists in database
        if ($queryResult) {
            $settingGroupId = $queryResult['setting_groups_id'];
        } else {
            $settingGroupId = VSSettingGroup::getInstance()->insert(array(
                'setting_groups_key'  => $groupKey,
                'setting_groups_name' => ucfirst($groupKey),
            ));
        }

        $arrColumns  = array('settings_setting_groups_id', 'settings_value');
        $arrWhere    = array('settings_key' => $key);
        $queryResult = self::getInstance()->first($arrColumns, $arrWhere);

        // If setting key not exists in database
        if (!$queryResult) {
            self::getInstance()->insert(array(
                'settings_setting_groups_id' => $settingGroupId,
                'settings_key'               => $key,
                'settings_value'             => $value,
            ));
        } else {
            $value = $queryResult['settings_value'];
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

        $groupFile = self::$__settingPath . $groupKey . INI_EXT;
        // ddd($key, $value, $groupKey, self::$__settings[$groupKey][$key], $groupFile);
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
        $groupFile = self::$__settingPath . $groupKey . INI_EXT;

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

    public function getByGroup($groupId, $type = self::TYPE_ADMIN)
    {
        if (empty($groupId)) {
            return array();
        }

        $list = $this->get(
            array(),
            array(
                $this->_fieldPrefix . 'setting_groups_id' => $groupId,
                $this->_fieldPrefix . 'type'              => $type,
            )
        );
        $data = array();

        foreach ($list as $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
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
                'settings_key',
                'settings_title',
                'settings_value',
                'settings_description',
            );
        }

        return $this->get(
            $arrSelect,
            array('settings_setting_groups_id' => $groupId)
        );
    }

    public function insertData($data = array())
    {
        if (empty($data)) {
            return false;
        }

        return $this->insert($data);
    }

    public function updateDataById($id, $data = array())
    {
        if (empty($data)) {
            return false;
        }

        return $this->update(
            $data,
            array(
                'settings_id' => $id,
            )
        );
    }

    public function updateSingle($key, $value)
    {
        return $this->update(
            array('settings_value' => $value),
            array('settings_key' => $key)
        );
    }

    public function changeGroup($groupId, $listSettingIds)
    {
        if (empty($groupId)) {
            return false;
        }

        if (empty($listSettingIds) || !is_array($listSettingIds)) {
            return false;
        }
        // ddd($groupId, $listSettingIds);
        foreach ($listSettingIds as $k => $v) {
            $this->update(
                array('settings_setting_groups_id' => $groupId),
                array('settings_id' => $v)
            );
        }

        return true;
    }

    public function multiDelete($listSettingIds)
    {
        if (empty($listSettingIds) || !is_array($listSettingIds)) {
            return false;
        }

        foreach ($listSettingIds as $k => $v) {
            $setting = $this->findById($v);

            $this->delete($v);

            $this->removeCacheFile($setting['settings_key']);
        }

        return true;
    }

    public function deleteByKey($key)
    {
        return $this->massDelete(
            array('settings_key' => $key)
        );
    }

    public function getIdByKey($key)
    {
        $item = $this->get(
            array($this->_primaryKey),
            array($this->_fieldPrefix . 'key' => $key)
        );

        if (isset($item[0][$this->_primaryKey]) && !empty($item[0][$this->_primaryKey])) {
            return $item[0][$this->_primaryKey];
        }

        return false;
    }

    public function getByKey($key)
    {
        $key  = VSString::filterDataKey($key);
        $item = $this->first(
            array(),
            array($this->_fieldPrefix . 'key' => $key)
        );

        if ($item[$this->_primaryKey]) {
            return clone $this->_entity->init($item);
        }

        return false;
    }
}
