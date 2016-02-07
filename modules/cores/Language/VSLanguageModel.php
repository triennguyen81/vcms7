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
    private $__lang = null;

    public function __construct()
    {
        parent::__construct();
        $this->_langItemModel = VSModel::getInstance()->load($this,"VSLanguageItemModel");
    }

    public function deleteLanguage($languageId = 0) {
        $language = $this->getLanguage($languageId);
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
            throw new VSException(__CLASS__."::".__FUNCTION__." - Language type must be specified to get language group");
        }

        $languageType = ($langType=='admin')?0:1;

        return $this->_langItemModel->getGroups($languageId,$languageType);
    }

    public function getLanguage($languageId=0) {
        $languageId = intval($languageId);

        if(isset($this->__languages[$languageId])) return $this->__languages[$languageId];

        $languageData = $this->get(array(),array($this->_primaryKey => $languageId));
        if(empty($languageData)) {
            throw new VSException("Không tìm thấy ngôn ngữ với id được cung cấp",'language_not_exist');
        }

        $language = clone $this->_entity->init(current($languageData));
        $this->__languages[$language->getId()] = $language;

        return $language;
    }

    public function setStatus($languageId = 0, $status=0) {
        $data = array($this->_fieldPrefix.'status' => $status);
        $this->edit($languageId,$data);
    }

    public function edit($languageId = 0, $data=array()) {
        $languageItem = $this->getLanguage($languageId);

        $languageItem = $this->_entity->init($data);

        $result = $this->update($languageItem->getMappingData(),array($this->_primaryKey => $languageItem->getId()));
        if($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật ngôn ngữ",'language_update_error');
        }

        return true;
    }

    public function add($data=array()) {
        $this->_entity->init($data);

        $languageId = $this->insert($this->_entity->getMappingData());

        if (!$languageId) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu ngôn ngữ",'language_insert_error');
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
