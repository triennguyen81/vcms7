<?php
/**
 * Class VSRedirectModel
 */

class VSRedirectModel extends VSModel
{
    protected $table      = TABLE_PREFIX . 'redirects';
    protected $primaryKey = 'redirects_id';

    public function __construct()
    {
        parent::__construct();
    }
}
