<?php
/**
 * Class VSLanguageModel
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

    /**
     * Remove a language and all of its language items.
     * @param  integer $languageId - Id of language to remove.
     */
    public function remove($languageId = 0) {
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

    /**
     * Search value of language items of specified language.
     * @param  string $keyword  - Keyword to search value.
     * @param  integer $langType - Language type (admin or public).
     * @param integer $languageId - Id of language want to search.
     * @return array           - List of language items.
     */
    public function searchValue($keyword,$langType,$languageId) {
        $result = $this->_langItemModel->searchValue($keyword,$langType,$languageId);
        $this->_pagingElements = $this->_langItemModel->getPagingElements();

        return $result;
    }

    public function deleteItem($itemId) {
        // Getting item
        $item = $this->_langItemModel->getItem($itemId);
        // Getting language
        $language = $this->getItem($item->getLanguagesId());

        $this->_langItemModel->deleteItem($item,$language);

        return $item;
    }

    /**
     * Saving language item
     * @param  [type] $langItemKey   - Key of item to save.
     * @param  [type] $langItemValue - Value to save.
     * @param  integer $languageId    - Id of language to save.
     * @param  string $langType      - Admin or public type.
     * @return boolean                Result true or fail.
     */
    public function saveItem($itemId, $itemValue) {
        // Getting item
        $item = $this->_langItemModel->getItem($itemId);
        // Setting new value
        $item->setValue($itemValue);
        // Getting language
        $language = $this->getItem($item->getLanguagesId());

        return $this->_langItemModel->saveItem($item, $language);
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
}
