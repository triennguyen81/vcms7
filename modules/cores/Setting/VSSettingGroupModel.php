<?php
/**
 * Class VSSettingGroupModel
 */

class VSSettingGroupModel extends VSModel
{
    protected $tableName  = TABLE_PREFIX . 'setting_groups';
    protected $primaryKey = 'setting_groups_id';

    public function __construct()
    {
        parent::__construct();
    }
}
