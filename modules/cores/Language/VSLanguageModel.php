<?php
/**
 * Class VSLanguageModel
 */

class VSLanguageModel extends VSModel
{
    protected $tableName  = TABLE_PREFIX . 'languages';
    protected $primaryKey = 'languages_id';

    public function __construct()
    {
        parent::__construct();
    }
}
