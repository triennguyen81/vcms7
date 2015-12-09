<?php
/**
 * Class VSSettingGroupModel
 */

class VSSettingGroupModel extends VSModel
{
    protected $table      = TABLE_PREFIX . 'setting_groups';
    protected $primaryKey = 'setting_groups_id';

    public function __construct()
    {
        parent::__construct();
    }
}
