<?php
/**
 * Class VSRedirectModel
 */

class VSRedirectModel extends VSModel
{
    protected $tableName  = TABLE_PREFIX . 'redirects';
    protected $primaryKey = 'redirects_id';

    public function __construct()
    {
        parent::__construct();
    }
}
