<?php
/**
 * Class VSSettingModel
 */

class VSSettingModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'settings';
    protected $_primaryKey = 'settings_id';

    public function __construct()
    {
        parent::__construct();
        $this->settingGroup = VSModel::getInstance()->load($this, 'VSSettingGroupModel');
    }

    public function index()
    {

    }

    public function init()
    {
        $sql = "";
        $sql .= "SELECT `settings_key`, `settings_value`, `setting_groups_key` ";
        $sql .= "FROM `" . TABLE_PREFIX . "settings` AS `set` ";
        $sql .= "INNER JOIN `" . TABLE_PREFIX . "setting_groups` AS `setgp` ON (`set`.`settings_setting_groups_id` = `setgp`.`setting_groups_id`) ";
        $sql .= "ORDER BY `setgp`.`setting_groups_id`";

        $results = self::query($sql);
        foreach ($results as $key => $value) {
            VSConfig::setSetting($value['settings_key'], $value['settings_value'], $value['setting_groups_key']);
            VSView::getInstance()->setGlobal($value['settings_key'], $value['setting_groups_key']);
        }
    }

    public function get($key, $value = '', $group = '')
    {
        if (empty($group)) {
            //Setting
            $setting = self::first(array('settings_setting_groups_id', 'settings_value'), array('settings_key' => $key));
            //Setting Group
            $setgrp = $this->settingGroup->first(array('setting_groups_key'), array('setting_groups_id' => $setting['settings_setting_groups_id']));
            $group  = $setgrp['setting_groups_key'];
        }
        $data = VSConfig::getSetting($key, $group);
        if (empty($data)) {
            $data = $setting['settings_value'];
            if (!empty($value) && !empty($group)) {
                VSConfig::setSetting($key, $value, $group);
            }
        }
        return $data;
    }

    public function set($key, $value, $group = '')
    {
        //Setting
        $setting = self::first(array('settings_id', 'settings_setting_groups_id'), array('settings_key' => $key));
        self::update(array('settings_value' => $value), array('settings_id' => $setting['settings_id']));
        //Setting Group
        $setgrp = $this->settingGroup->first(array('setting_groups_key'), array('setting_groups_id' => $setting['settings_setting_groups_id']));
        //Config Setting
        $group  = $setgrp['setting_groups_key'];
        $result = VSConfig::getSetting($key, $group);
        if ($value != $result && !empty($group)) {
            VSConfig::setSetting($key, $value, $group);
        }
    }
}
