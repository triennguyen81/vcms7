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

    public function getItem($langItemId = 0) {
        if(empty($langItemId)) {
            throw new Exception(__CLASS__."::".__FUNCTION__." - Language item id must be specified to get it");
        }

        $langItemData = $this->get(array(),array($this->_primaryKey => $langItemId));

        if(empty($langItemData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There is no item with specified id");
            return;
        }

        $langItem = $this->_entity->init(current($langItemData));
        $this->_items[$langItem->getKey()] = $langItem;

        return $langItem;
    }

    public function saveItem($langItem, $langItemValue, $langCode) {
        $langItem->setValue($langItemValue);
        $result = $this->update($langItem->getMappingData(),array($this->_primaryKey => $langItem->getId()));
        if($result=== false) return;

        $langType = $langItem->getType()?'public':'admin';
        $this->_langPath = VS_LANG_PATH . $langType . DS . strtolower($langCode) . DS;
        $this->_writeFile($langItem->getKey(),$langItemValue);

        return true;
    }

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
