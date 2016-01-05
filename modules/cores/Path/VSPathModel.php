<?php
/**
 * Class VSPathModel
 */

class VSPathModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'paths';
    protected $_primaryKey = 'paths_id';

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {

    }
}
