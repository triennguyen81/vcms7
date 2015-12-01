<?php
/**
 * Class VSAdminModel
 */

require_once MYSQL_OBJECT_PATH;

class VSAdminModel extends VSModel
{
    protected $dbTable    = TABLE_PREFIX . 'admin';
    protected $primaryKey = 'admin_id';
    protected $dbFields   = array(
        'admin_id'       => array('int', 'required'),
        'admin_email'    => array('text', 'required'),
        'admin_password' => array('text', 'required'),
    );
    public $returnType = 'Array';
}
