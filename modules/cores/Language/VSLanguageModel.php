<?php
/**
 * Class VSLanguageModel
 */

class VSLanguageModel extends VSLanguage
{
    protected $_tableName  = TABLE_PREFIX . 'languages';
    protected $_primaryKey = 'languages_id';
    protected $_fieldPrefix = 'languages_';
    private $__languages = array();

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll() {
        $languagesData = $this->get(array(), array(), "ORDER BY ".$this->_primaryKey);
        foreach ($languagesData as $k => $v) {
            $languageItem = clone $this->_entity->init($v);
            $this->__languages[$languageItem->getId()] = $languageItem;
        }

        return $this->__languages;
    }
}
