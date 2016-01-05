<?php
/**
 * Class VSModuleModel
 */

class VSModuleModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'modules';
    protected $_primaryKey = 'modules_id';

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {

    }
}
