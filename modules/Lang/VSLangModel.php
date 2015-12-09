<?php
/**
 * Class VSLangModel
 */

class VSLangModel extends VSModel
{
    protected $table      = TABLE_PREFIX . 'lang_items';
    protected $primaryKey = 'lang_items_id';

    public function __construct()
    {
        parent::__construct();
        $this->language = new VSLanguageModel();
    }
}
