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
        $this->_entity = VSEntity::getInstance()->load($this, 'VSLanguageEntity');
    }

    public function getLanguage($languageId=0) {
        $languageId = intval($languageId);

        if(isset($this->__languages[$languageId])) return $this->__languages[$languageId];

        $languageData = $this->get(array(),array($this->_primaryKey => $languageId));
        $language = clone $this->_entity->init(current($languageData));
        $this->__languages[$language->getId()] = $language;

        return $language;
    }

    public function add($data=array()) {
        $this->_entity->init($data);
        $this->_entity->setStatus($data['languages_status']);
        
        $languageId = $this->insert($this->_entity->getMappingData());

        if (!$languageId) {
            return;
        }

        $this->_entity->setId($languageId);

        return $languageId;
    }

    public function getEntity($data=array()) {
        $this->_entity->init($data);
        return clone $this->_entity;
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
