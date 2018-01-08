<?php
/**
 * Class VSLanguageModel
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSLanguageModel extends VSLanguage
{
    protected $_tableName   = TABLE_PREFIX . 'languages';
    protected $_primaryKey  = 'languages_id';
    protected $_fieldPrefix = 'languages_';

    protected $_modelItem = null;

    public function __construct()
    {
        parent::__construct();
        $this->_modelItem = VSModel::load($this, 'Item');
    }

    /**
     * Change content language in backend.
     * @param  VSLanguageEntity $language
     */
    public function changeLanguage(VSLanguageEntity $language) {
        VSSession::set('content_language_code', $language->getCode());
        // Set success alert
        VSAlert::setSuccess(VSString::format(
            $this->lang->t('language_change_sucess', 'Hệ thống đã chuyển sang ngôn ngữ <b>%s (%s)</b>'),
            $language->getName(), $language->getCode()
        ));
        // Set info alert
        VSAlert::setInfo(VSString::format(
            $this->lang->t('language_change_info', 'Mọi điều chỉnh của bạn tiếp theo sẽ thay đổi nội dung của ngôn ngữ <b>%s</b> ngoài website'),
            $language->getName()
        ));
    }

    public function getLanguageItems($languageId = 0)
    {
        return $this->_modelItem->getLanguageItems($languageId);
    }

    /**
     * Empty language. All item of specified language will be deleted.
     * @param  integer $languageId - Id of language want to empty
     */
    public function emptyLanguage($languageId = 0)
    {
        $language = $this->getItem($languageId);
        $this->_modelItem->deleteLanguage($language);
    }

    /**
     * Remove a language and all of its language items.
     * @param  integer $languageId - Id of language to remove.
     */
    public function remove($languageId = 0)
    {
        $language = $this->getItem($languageId);
        // Check if this one is default language
        if ($language->isDefault()) {
            throw new VSException(
                'Bạn không thể xoá ngôn ngữ mặc định',
                'language_delete_default'
            );
        }
        // Check if this one is active language
        if ($language->isActive()) {
            throw new VSException(
                'Bạn không thể xoá ngôn ngữ đang hoạt động',
                'language_delete_active'
            );
        }

        // First deleting language item
        $this->_modelItem->deleteLanguage($language);

        if (!$this->delete($languageId)) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá ngôn ngữ: ' . $language->getName(),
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
    public function searchValue($keyword, $langType, $languageId)
    {
        $result                = $this->_modelItem->searchValue($keyword, $langType, $languageId);
        $this->_pagingElements = $this->_modelItem->getPagingElements();

        return $result;
    }

    public function deleteItem($itemId = 0)
    {
        // Getting item
        $item = $this->_modelItem->getItem($itemId);
        // Getting language
        $language = $this->getItem($item->getLanguagesId());

        $this->_modelItem->deleteItem($item, $language);

        return $item;
    }

    /**
     * Saving language item
     * @param  integer $itemId   - Item id want to save or copy its key to save new item for translation.
     * @param  string $itemValue - Value to save.
     * @param  integer $languageId    - Id of language to save.
     * @return boolean                Result true or fail.
     */
    public function saveItem($itemId, $itemValue, $languageId)
    {
        if (empty($itemId)) {
            throw new VSException('Không xác định được đoạn văn bản để thực hiện thay đổi', 'language_save_itemid_empty');
        }
        if (empty($itemValue)) {
            throw new VSException('Văn bản yêu cầu rỗng', 'language_save_value_empty');
        }
        if (empty($languageId)) {
            throw new VSException('Không xác định được ngôn ngữ', 'language_save_language_empty');
        }

        // Getting item
        $item = $this->_modelItem->getItem($itemId);
        // Setting new value
        $item->setValue($itemValue);
        // Getting language
        $language = $this->getItem($languageId);

        return $this->_modelItem->saveItem($item, $language);
    }

    public function getItemsByGroup($languageId, $langType, $langGroup)
    {
        return $this->_modelItem->getByGroup($languageId, $langType, $langGroup);
    }

    /**
     * Get groups of lang items.
     * @param $languageId - Id of language want to get groups.
     * @param string $langType - Admin or public type.
     * @return array - group of lang items.
     */
    public function getGroups($languageId, $langType)
    {
        if (empty($languageId) || is_null($langType)) {
            throw new VSException(__METHOD__ . ' - Language id, type must be specified to get language group');
        }

        $languageType = VSLanguageItem::TYPE[$langType]; //=='admin')?0:1;

        return $this->_modelItem->getGroups($languageId, $languageType);
    }
}
