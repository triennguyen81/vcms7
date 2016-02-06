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
        $this->_langItemModel = VSModel::getInstance()->load($this,"VSLanguageItemModel");
    }

    public function searchValue($keyword,$langType) {
        return $this->_langItemModel->searchValue($keyword,$langType);
    }

    public function deleteItem($langItemKey,$langType, $languageId) {
        if(empty($langItemKey) || empty($langType) || empty($languageId)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Language id, type, item key must be specified to delete: ".__LINE__);
            return false;
        }

        $language = $this->getLanguage($languageId);
        if(empty($language)) return false;

        return $this->_langItemModel->deleteItem($langItemKey,$langType,$language);
    }

    public function saveItem($langItemKey, $langItemValue,$languageId, $langType) {
        $language = $this->getLanguage($languageId);

        return $this->_langItemModel->saveItem($langItemKey, $langItemValue,$langType,$language);
    }

    public function getItems($languageId,$langType,$langGroup) {
        return $this->_langItemModel->getItems($languageId,$langType,$langGroup);
    }

    /**
     * Get group of lang items. Always get group of default language
     * @param $languageId - Id of language want to get groups.
     * @param $langType - Admin or public type.
     * @return array - group of lang items.
     */
    public function getGroups($languageId,$langType) {
        if(is_null($langType)) {
            throw new Exception(__CLASS__."::".__FUNCTION__." - Language type must be specified to get language group");
        }

        $languageType = ($langType=='admin')?0:1;

        return $this->_langItemModel->getGroups($languageId,$languageType);
    }

    public function getLanguage($languageId=0) {
        $languageId = intval($languageId);

        if(isset($this->__languages[$languageId])) return $this->__languages[$languageId];

        $languageData = $this->get(array(),array($this->_primaryKey => $languageId));
        if(empty($languageData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No language with specified id: ".__LINE__);
            return false;
        }

        $language = clone $this->_entity->init(current($languageData));
        $this->__languages[$language->getId()] = $language;

        return $language;
    }

    public function edit($languageId = 0, $data=array()) {
        $languageItem = $this->getLanguage($languageId);
        if(empty($languageItem)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Language with specified id does not exist: ".__LINE__);
            return;
        }

        $languageItem = $this->_entity->init($data);

        $result = $this->update($languageItem->getMappingData(),array($this->_primaryKey => $languageItem->getId()));
        if($result === false) return;

        return true;
    }

    public function add($data=array()) {
        $this->_entity->init($data);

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

    public function getAll($active=false) {
        $condition = array();
        if($active) $condition = array($this->_fieldPrefix.'status' => 1);

        $languagesData = $this->get(array(), $condition, "ORDER BY ".$this->_primaryKey);
        foreach ($languagesData as $k => $v) {
            $languageItem = clone $this->_entity->init($v);
            $this->__languages[$languageItem->getId()] = $languageItem;
        }

        return $this->__languages;
    }
}
