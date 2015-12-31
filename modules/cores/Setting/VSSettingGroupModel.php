<?php
/**
 * Class VSSettingGroupModel
 */

class VSSettingGroupModel extends VSBackendModel
{
    protected $_tableName  = TABLE_PREFIX . 'setting_groups';
    protected $_primaryKey = 'setting_groups_id';

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {

    }
}
