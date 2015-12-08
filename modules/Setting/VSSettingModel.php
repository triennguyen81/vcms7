<?php
/**
 * Class VSSettingModel
 */

class VSSettingModel extends VSModel
{
    private $db;
    protected $table      = TABLE_PREFIX . 'settings';
    protected $primaryKey = 'settings_id';

    public function __construct($data = array())
    {
        $vs       = new VSDatabase();
        $this->db = $vs->getConnection();
    }

    public function get()
    {

    }

    public function set($value)
    {

    }
}
