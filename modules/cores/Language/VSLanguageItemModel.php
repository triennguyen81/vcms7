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

    public function searchValue($keyword,$langType) {
        if(empty($keyword) || empty($langType)) {
            throw new Exception($this->lang->t('language_search_empty',"Bắt buộc phải truyền vào keyword, language type để tìm kiếm cụm từ"));
        }

        $checkString = preg_replace('~[^a-z0-9]+~i', '', $keyword);
        if(strlen($checkString) < 3) {
            throw new Exception($this->lang->t('language_search_length',"Từ khoá tìm kiếm phải có tối thiểu 3 ký tự thuộc Alphanumeric"));
        }

        $langType = $langType=='admin'?0:1;
        // Filter keyword
        $keyword = preg_replace('/[^a-zA-Z0-9 ]/','', $keyword);

        $searchSql = "SELECT * FROM `".$this->_tableName.
        "` WHERE MATCH(`".$this->_fieldPrefix."value`) AGAINST('".$keyword."')".
        " AND `".$this->_fieldPrefix.'type`='.$langType.
        " ORDER BY `".$this->_fieldPrefix.'key`,`'.$this->_fieldPrefix."languages_id`";

        $langItemData = $this->query($searchSql);

        $langItems = array();
        foreach($langItemData as $langItem) {
            $langItems[$langItem[$this->_fieldPrefix.'key']][$langItem[$this->_fieldPrefix.'languages_id']] = $langItem[$this->_fieldPrefix.'value'];
        }

        return $langItems;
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
