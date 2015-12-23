<?php
/**
 * Class VSPathModel
 */

class VSPathModel extends VSModel
{
    protected $tableName  = TABLE_PREFIX . 'paths';
    protected $primaryKey = 'paths_id';

    public function __construct()
    {
        parent::__construct();
    }
}
