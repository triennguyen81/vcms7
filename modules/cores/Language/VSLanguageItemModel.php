<?php
/**
 * Class VSLanguageModel
 */

class VSLanguageItemModel extends VSLanguageItem
{
    public function __construct()
    {
        parent::__construct();
    }

    public function deleteItem($key, $langType, $language) {
        $this->_langPath = VS_LANG_PATH . $langType . DS . strtolower($language->getCode()) . DS;
        $this->_langType = $langType;
        $this->_languageId = $language->getId();

        return $this->removeKey($key);
    }

    public function getItemById($langItemId=0) {
        if(empty($langItemId)) {
            throw new Exception(__CLASS__."::".__FUNCTION__." - Language item id must be specified to get it");
        }

        $langItemData = $this->get(array(),array(
            $this->_primaryKey => $langItemId
        ));

        if(empty($langItemData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There is no item with specified id");
            return;
        }

        $langItem = $this->_entity->init(current($langItemData));
        $this->_items[$langItem->getKey()] = $langItem;

        return $langItem;
    }

    public function saveItem($langItemKey, $langItemValue, $langType, $language) {
        $this->_langPath = VS_LANG_PATH . $langType . DS . strtolower($language->getCode()) . DS;

        return $this->set($language->getId(),$langType,$langItemKey,$langItemValue);
    }

    /**
     * Get group of lang items.
     * @param $languageId - Id of language want to get groups
     * @param $langType - Admin or public type.
     * @return array - group of lang items.
     */
    public function getGroups($languageId,$langType) {
        if(empty($languageId) || is_null($langType)) {
            throw new Exception(__CLASS__."::".__FUNCTION__." - Language id and language type must be specified to get language group");
        }

        $groupData = $this->get(array('DISTINCT('.$this->_fieldPrefix."group) as groupName"),array(
            $this->_fieldPrefix."languages_id"  => $languageId,
            $this->_fieldPrefix."type"          => $langType
        ), "ORDER BY ".$this->_fieldPrefix."group");

        $groups = array();
        foreach($groupData as $group) {
            $groups[] = $group['groupName'];
        }

        return $groups;
    }
}
