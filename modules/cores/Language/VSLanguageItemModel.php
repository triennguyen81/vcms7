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

    public function deleteLanguage($language) {
        // Starting transaction
        $this->start();
        // First deleting all items matched with specified language id in database
        $result = $this->massDelete(array($this->_fieldPrefix.'languages_id' => $language->getId()));

        if($result === false) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình xoá tất cả items của ngôn ngữ",
                'language_item_delete_language_error'
            );
        }

        // Now deleting language folder
        $adminLangPath = VS_LANG_PATH.'admin'.DS.$language->getCode();
        $publicLangPath = VS_LANG_PATH.'public'.DS.$language->getCode();


        if(file_exists($adminLangPath)) {
            if(!VSDir::remove($adminLangPath)) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình xoá thư mục ngôn ngữ admin",
                    'lang_item_delete_admin_folder_error'
                );
            }
        }

        if(file_exists($publicLangPath)) {
            if(!VSDir::remove($publicLangPath)) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình xoá thư mục ngôn ngữ public",
                    'lang_item_delete_public_folder_error'
                );
            }
        }

        $this->end();
    }

    public function searchValue($keyword,$langType) {
        if(empty($keyword) || empty($langType)) {
            throw new VSException(
                "Bắt buộc phải truyền vào keyword, language type để tìm kiếm cụm từ",
                'language_search_empty'
            );
        }

        $checkString = preg_replace('~[^a-z0-9]+~i', '', $keyword);
        if(strlen($checkString) < 3) {
            throw new VSException(
                "Từ khoá tìm kiếm phải có tối thiểu 3 ký tự thuộc Alphanumeric",
                'language_search_length'
            );
        }

        $langType = $langType=='admin'?0:1;
        // Filter keyword
        $strSpecial = "~ ` ! @ # $ % ^ & * ( ) { } [ ] : ; \" ' , . / ? < >";
        $arrSpecial = explode(" ",$strSpecial);
        $keyword = str_replace($arrSpecial,'',$keyword);

        $searchSql = "SELECT * FROM `".$this->_tableName.
        "` WHERE MATCH(`".$this->_fieldPrefix."value`) AGAINST('".$keyword."' IN NATURAL LANGUAGE MODE)".
        " AND `".$this->_fieldPrefix.'type`='.$langType;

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
            throw new VSException(__CLASS__."::".__FUNCTION__." - Language item id must be specified to get it");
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
            throw new VSException(__METHOD__." - Language id and language type must be specified to get language group");
        }

        $groupData = $this->get(array('DISTINCT('.$this->_fieldPrefix."group) as groupName"),array(
            $this->_fieldPrefix."languages_id"  => $languageId,
            $this->_fieldPrefix."type"          => $langType
        ), "ORDER BY ".$this->_fieldPrefix."group");

        if(empty($groupData)) {
            throw new VSException(
                "Chưa có group nào được khởi tạo cho ngôn ngữ",
                'language_no_group'
            );
        }

        $groups = array();
        foreach($groupData as $group) {
            $groups[] = $group['groupName'];
        }

        return $groups;
    }
}
