<?php
/**
 * Class VSRedirectModel
 */

class VSRedirectModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'redirects';
    protected $_primaryKey = 'redirects_id';

    public function __construct()
    {
        parent::__construct();
    }
}
