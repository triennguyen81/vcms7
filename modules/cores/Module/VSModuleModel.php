<?php
/**
 * Class VSModuleModel
 */

class VSModuleModel extends VSModel
{
    protected $tableName  = TABLE_PREFIX . 'modules';
    protected $primaryKey = 'modules_id';

    public function __construct()
    {
        parent::__construct();
    }
}
