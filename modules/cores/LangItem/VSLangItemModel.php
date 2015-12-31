<?php
/**
 * Class VSLangItemModel
 */

class VSLangItemModel extends VSBackendModel
{
    protected $_tableName  = TABLE_PREFIX . 'lang_items';
    protected $_primaryKey = 'lang_items_id';

    public function __construct()
    {
        parent::__construct();
        $this->language = new VSLanguageModel();
    }

    public function init()
    {
        $sql = "";
        $sql .= "SELECT * ";
        $sql .= "FROM `" . TABLE_PREFIX . "lang_items` AS `lait` ";
        $sql .= "INNER JOIN `" . TABLE_PREFIX . "languages` AS `la` ON (`lait`.`lang_items_languages_id` = `la`.`languages_id`)";

        $results = self::query($sql);
        foreach ($results as $key => $value) {
            $lang = $this->language->first(array('languages_code'), array('languages_id' => $value['lang_items_languages_id']));
            VSConfig::lang($lang['languages_code'], $value['lang_items_type'], $value['lang_items_group'], $value['lang_items_key'], $value['lang_items_value']);
        }
    }
}
