<?php
/**
 * Class VSLanguageModel
 */

class VSLanguageModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'languages';
    protected $_primaryKey = 'languages_id';

    public function __construct()
    {
        parent::__construct();
    }
}
