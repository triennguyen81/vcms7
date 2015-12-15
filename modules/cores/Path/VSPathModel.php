<?php
/**
 * Class VSPathModel
 */

class VSPathModel extends VSModel
{
    protected $table      = TABLE_PREFIX . 'paths';
    protected $primaryKey = 'paths_id';

    public function __construct()
    {
        parent::__construct();
    }
}
