<?php
/**
 * Class VSRedirectModel
 */

class VSRedirectModel extends VSModel
{
    protected $_tableName  = TABLE_PREFIX . 'redirects';
    protected $_primaryKey = 'redirects_id';

    public function __construct()
    {
        parent::__construct();
    }
}
