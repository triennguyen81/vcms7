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

    public function getItem($langItemKey,$langItemType,$languageId) {
        if(empty($langItemKey) || empty($langItemType) || empty($languageId)) {
            throw new Exception(__CLASS__."::".__FUNCTION__." - Language item key, type, language id must be specified to get it");
        }

        $langItemData = $this->get(array(),array(
            $this->_fieldPrefix.'key' => $langItemKey,
            $this->_fieldPrefix.'type'=> $langItemType=='admin'?0:1,
            $this->_fieldPrefix.'languages_id' => $languageId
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
        $langItem = $this->getItem($langItemKey,$langType,$language->getId());

        // Language item doesn't exist? Insert it
        if(empty($langItem)) {
            $langGroup = current(explode("_", $langItemKey));
            $itemData = array(
                $this->_fieldPrefix.'languages_id' => $language->getId(),
                $this->_fieldPrefix.'group' => $langGroup,
                $this->_fieldPrefix.'type'  => $langType=='admin'?0:1,
                $this->_fieldPrefix.'key'   => $langItemKey,
                $this->_fieldPrefix.'value' => $langItemValue
            );
            $langItemId = $this->insertItem($itemData);
            if(empty($langItemId)) {
                VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while inserting language item: ".__LINE__);
                return;
            }
        }
        else {
            $langItem->setValue($langItemValue);
            $result = $this->update($langItem->getMappingData(),array($this->_primaryKey => $langItem->getId()));
            if($result === false) {
                VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while updating language item: ".__LINE__);
                return;
            }
        }

        $this->_langPath = VS_LANG_PATH . $langType . DS . strtolower($language->getCode()) . DS;
        $this->_writeFile($langItemKey,$langItemValue);

        return true;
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
