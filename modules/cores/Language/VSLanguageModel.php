<?php
/**
 * Class VSLanguageModel
 */

class VSLanguageModel extends VSLanguage
{
    protected $_tableName  = TABLE_PREFIX . 'languages';
    protected $_primaryKey = 'languages_id';
    protected $_fieldPrefix = 'languages_';

    public function __construct()
    {
        parent::__construct();
        $this->_langItemModel = VSModel::getInstance()->load($this,"VSLanguageItemModel");
    }

    public function deleteLanguage($languageId = 0) {
        $language = $this->getItem($languageId);
        // Check if this one is default language
        if($language->isDefault()) {
            throw new VSException(
                "Bạn không thể xoá ngôn ngữ mặc định",
                'language_delete_default'
            );
        }
        // Check if this one is active language
        if($language->isActive()) {
            throw new VSException(
                "Bạn không thể xoá ngôn ngữ đang hoạt động",
                'language_delete_active'
            );
        }

        // First deleting language item
        $this->_langItemModel->deleteLanguage($language);

        if(!$this->delete($languageId)) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình xoá ngôn ngữ: ".$language->getName(),
                'language_delete_error'
            );
        }
    }

    public function searchValue($keyword,$langType) {
        return $this->_langItemModel->searchValue($keyword,$langType);
    }

    public function deleteItem($langItemKey,$langType, $languageId) {
        if(empty($langItemKey) || empty($langType) || empty($languageId)) {
            throw new VSException(__METHOD__." - Language id, type, item key must be specified to delete");
        }

        $language = $this->getItem($languageId);

        return $this->_langItemModel->deleteItem($langItemKey,$langType,$language);
    }

    public function saveItem($langItemKey, $langItemValue,$languageId, $langType) {
        $language = $this->getItem($languageId);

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
            throw new VSException(__METHOD__." - Language type must be specified to get language group");
        }

        $languageType = ($langType=='admin')?0:1;

        return $this->_langItemModel->getGroups($languageId,$languageType);
    }

    public function getAll($active=false) {
        $condition = array();
        if($active) $condition = array($this->_fieldPrefix.'status' => 1);

        $languagesData = $this->get(array(), $condition, "ORDER BY ".$this->_primaryKey);
        foreach ($languagesData as $k => $v) {
            $languageItem = clone $this->_entity->init($v);
            $this->_items[$languageItem->getId()] = $languageItem;
        }

        return $this->_items;
    }
}
