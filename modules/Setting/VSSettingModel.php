<?php
/**
 * Class VSSettingModel
 */

error_reporting(E_ALL ^ E_STRICT);

class VSSettingModel extends VSModel
{
    private $db;
    protected $table      = TABLE_PREFIX . 'settings';
    protected $primaryKey = 'settings_id';

    public function __construct()
    {
        parent::__construct();
    }

    public function init()
    {
        $sql = "";
        $sql .= "SELECT * ";
        $sql .= "FROM `vcms_settings` AS `set` ";
        $sql .= "INNER JOIN `vcms_setting_groups` AS `setgp` ON (`set`.`settings_setting_groups_id` = `setgp`.`setting_groups_id`) ";
        $sql .= "ORDER BY `setgp`.`setting_groups_id`";

        $results = self::query($sql);
        foreach ($results as $key => $value) {
            VSConfig::setSetting($value['settings_key'], $value['settings_value'], $value['setting_groups_key']);
        }
    }

    public function get($key, $value = '', $group = '')
    {
        $result = VSConfig::getSetting($key, $group);
        if (empty($result) && !empty($value)) {
            VSConfig::setSetting($key, $value, $group);
        }
        return $result;
    }

    public function set($key, $value, $group = '')
    {
        $result = self::first(array('settings_id'), array('settings_key' => $key));
        self::update(array('settings_value' => $value), array('settings_id' => $result['settings_id']));

        $result = VSConfig::getSetting($key, $group);
        if ($value != $result) {
            VSConfig::setSetting($key, $value, $group);
        }
    }
}
