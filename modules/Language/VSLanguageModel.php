<?php
/**
 * Class VSLanguageModel
 */

class VSLanguageModel extends VSModel
{
    protected $table      = TABLE_PREFIX . 'languages';
    protected $primaryKey = 'languages_id';

    public function __construct()
    {
        parent::__construct();
    }
}
