<?php
/**
 * Class VSLanguageItemModel
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSLanguageItemModel extends VSLanguageItem
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Delete all language items of specified language.
     * @param  VSLanguageEntity $language - Entity of language want to delete its items.
     */
    public function deleteLanguage($language)
    {
        // Starting transaction
        $this->start();
        // First deleting all items matched with specified language id in database
        $result = $this->massDelete(array($this->_fieldPrefix . 'languages_id' => $language->getId()));

        if ($result === false) {
            $this->back();
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá tất cả items của ngôn ngữ',
                'language_item_delete_language_error'
            );
        }

        // Now deleting language folder
        $adminLangPath  = VS_LANG_PATH . 'admin' . DS . $language->getCode();
        $publicLangPath = VS_LANG_PATH . 'public' . DS . $language->getCode();

        if (file_exists($adminLangPath)) {
            if (!VSDir::remove($adminLangPath)) {
                $this->back();
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình xoá thư mục ngôn ngữ admin',
                    'lang_item_delete_admin_folder_error'
                );
            }
        }

        if (file_exists($publicLangPath)) {
            if (!VSDir::remove($publicLangPath)) {
                $this->back();
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình xoá thư mục ngôn ngữ public',
                    'lang_item_delete_public_folder_error'
                );
            }
        }

        $this->end();
    }

    /**
     * Search value of language items.
     * @param  string $keyword  - Keyword to search value.
     * @param  string $langType - Lang type (admin or public).
     * @param  integer $languageId - Id of language want to search.
     * @return array    - Results of language items.
     */
    public function searchValue($keyword, $langType, $languageId)
    {
        $langType = $langType == 'admin' ? 0 : 1;
        $languageId = intval($languageId);

        $items = $this->search($keyword, array('value'), array('type' => $langType,'languages_id' => $languageId));

        return $items;
    }

    public function deleteItem(VSLanguageItemEntity $item, VSLanguageEntity $language)
    {
        $langType = $item->getType()?'public':'admin';
        $this->_langPath   = VS_LANG_PATH . $langType . DS . strtolower($language->getCode()) . DS;

        return $this->remove($item->getId());
    }

    public function getItemById($langItemId = 0)
    {
        if (empty($langItemId)) {
            throw new VSException(__CLASS__ . '::' . __FUNCTION__ . ' - Language item id must be specified to get it');
        }

        $langItemData = $this->get(array(), array(
            $this->_primaryKey => $langItemId,
        ));

        if (empty($langItemData)) {
            VSDebug::logError(__CLASS__ . '::' . __FUNCTION__ . ' - There is no item with specified id');
            return;
        }

        $langItem                          = $this->_entity->init(current($langItemData));
        $this->_items[$langItem->getKey()] = $langItem;

        return $langItem;
    }

    public function saveItem($item, $language)
    {
        if(!$item instanceof VSEntity) {
            throw new VSException(__METHOD__.' - Item must be instance of VSEntity');
        }

        $langType = $item->getType()?'public':'admin';

        $this->_langPath = VS_LANG_PATH . $langType . DS . strtolower($language->getCode()) . DS;

        $result = $this->set($item->getKey(), $item->getValue(), $language->getId(), $langType);

        if($result === true) return $item;
    }

    /**
     * Get all items of specified language.
     * @param  integer $languageId - Id of language want to get items.
     * @return array              - List of language items.
     */
    public function getLanguageItems($languageId=0) {
        $languageId = intval($languageId);

        if(empty($languageId)) {
            throw new VSException(__METHOD__.' - Language id cannot be empty');
        }
        $data = $this->get(array(),array($this->_fieldPrefix.'languages_id' => $languageId));

        $items = array();
        foreach($data as $key => $value) {
            $item = clone $this->_entity->init($value);
            $items[$item->getId()] = $item;
        }

        return $items;
    }

    /**
     * Get groups of lang items.
     * @param $languageId - Id of language want to get groups
     * @param $langType - Admin or public type.
     * @return array - group of lang items.
     */
    public function getGroups($languageId, $langType)
    {
        if (empty($languageId) || is_null($langType)) {
            throw new VSException(__METHOD__ . ' - Language id and language type must be specified to get language group');
        }

        $groupData = $this->get(array('DISTINCT(' . $this->_fieldPrefix . 'group) as groupName'), array(
            $this->_fieldPrefix . 'languages_id' => $languageId,
            $this->_fieldPrefix . 'type'         => $langType,
        ), 'ORDER BY ' . $this->_fieldPrefix . 'group');

        if (empty($groupData)) {
            throw new VSException(
                'Chưa có group nào được khởi tạo cho ngôn ngữ',
                'language_no_group'
            );
        }

        $groups = array();
        foreach ($groupData as $group) {
            $groups[] = ucfirst($group['groupName']);
        }

        return $groups;
    }
}
