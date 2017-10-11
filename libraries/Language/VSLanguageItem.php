<?php
/**
 * Class VSLanguageItem
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Language 1.0
 */
class VSLanguageItem extends VSModelBackend
{
    private static $__instance = null;
    const ADMIN_TYPE = 0;
    const PUBLIC_TYPE = 1;
    const TYPE = array('admin' => 0, 'public' => 1);

    protected $_tableName   = TABLE_PREFIX . 'lang_items';
    protected $_primaryKey  = 'lang_items_id';
    protected $_fieldPrefix = 'lang_items_';

    /**
     * Array of ConfigLite objects that store language item.
     * @var array
     */
    private $__configs = array();

    protected $_languageId = 0;
    protected $_langType   = '';
    protected $_langPath   = '';

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = clone VSEntity::getInstance()->load($this);
    }

    public function setLangType($langType)
    {
        $this->_langType = $langType;
    }

    public function setLanguageId($languageId)
    {
        $this->_languageId = $languageId;
    }

    public function setLangPath($langPath)
    {
        $this->_langPath = $langPath;
    }

    /**
     * Remove item by a key.
     * @param  string $key - Key to remove.
     * @return boolean      - True if success.
     */
    public function removeKey($key)
    {
        if (is_null($key) || is_null($this->_languageId) || is_null($this->_langType)) {
            throw new VSException('Language id, type, key must be specified to get its lang items');
        }

        $langGroup = strstr($key, '_', true);
        // First, removing file
        try {
            $this->__loadFile($langGroup)->remove(null, $key);
            $this->__loadFile($langGroup)->save();
        } catch (Exception $e) {
            // Nothing to do, just ignore in case no key in file
        }

        $result = $this->massDelete(array(
            $this->_fieldPrefix . 'key'          => $key,
            $this->_fieldPrefix . 'languages_id' => $this->_languageId,
            $this->_fieldPrefix . 'type'         => $this->_langType,
            $this->_fieldPrefix . 'group'        => $langGroup,
        ));

        if ($result === false) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá language item',
                'language_delete_item_error'
            );
        }

        return true;
    }

    /**
     * Overwrite remove method of parent.
     * @param  integer $itemId - Id of item to remove.
     * @return boolean          - True if success.
     */
    public function remove($itemId=0)
    {
        $item = $this->getItem($itemId);
        $key = $item->getKey();

        $this->_languageId = $item->getLanguagesId();
        $this->_langType = $item->getType();
        return $this->removeKey($key);
    }

    /**
     * Get language items of language group with specified type and language id.
     * @param  integer $languageId - Id of language want to get items.
     * @param  string $langType   - Type of language (admin or public).
     * @param  string $langGroup  - Group of items, usually is prefix of key.
     * @return array             - List of items.
     */
    public function getByGroup($languageId = 0, $langType = '', $langGroup = null)
    {
        if (empty($languageId)) {
            throw new VSException(__METHOD__.' - Language Id is empty');
        }

        if(empty($langGroup)) {
            throw new VSException(__METHOD__.' - Language group is empty');
        }

        if(is_null($langType)) {
            throw new VSException(__METHOD__ . ' - Language type is null');
        }

        $langItemsData = $this->get(array(), array(
            $this->_fieldPrefix . 'languages_id' => $languageId,
            $this->_fieldPrefix . 'group'        => $langGroup,
            $this->_fieldPrefix . 'type'         => self::TYPE[$langType],
        ));

        // Set all items to array
        $items = array();
        if (!empty($langItemsData)) {
            foreach ($langItemsData as $langItemData) {
                $langItem                   = clone $this->_entity->init($langItemData);
                $items[$langItem->getKey()] = $langItem;
            }
            $this->_items = array_merge($items, $this->_items);
        }

        return $items;
    }

    /**
     * Get the text of an item specified by key.
     * @param  string $key          - Key to get text.
     * @param  string $defaultValue - Default value, if specified key doesn't exist.
     * @return string               - Text of specified key or default passed value.
     */
    public function getText($key, $defaultValue = '')
    {
        if (empty($key)) {
            // Just do nothing and returning default value
            VSDebug::logError(__METHOD__ . ' - no key specified to get lang item');
            VSDebug::logError('Returning default value: ' . $defaultValue);
            return $defaultValue;
        }

        // Identify item group by key
        $langGroup = strstr($key, '_', true);
        // First load value from file
        try {
            $value = $this->__loadFile($langGroup)->getString(null, $key);
        } catch (Exception $e) {
            VSDebug::logError($e->getMessage());
            $value = null;
        }

        // If key & value are existed, just return it
        if (!empty($value)) {
            return $value;
        }

        // Value is not in file
        if (isset($this->_items[$key])) {
            $value = $this->_items[$key]->getValue();
            $this->_writeFile($key, $value);
            return $value;
        }

        // Key not exist in items array? Getting it from database
        $items = $this->getByGroup($this->_languageId, $this->_langType, $langGroup);
        // Check key again
        if (isset($items[$key])) {
            $value = $items[$key]->getValue();
            $this->_writeFile($key, $value);
            return $value;
        }
        // This key does not exist in both database & file, setup new one
        $this->set($key, $defaultValue, $this->_languageId, $this->_langType);

        return $defaultValue;
    }

    /**
     * Get language item specified by key, type, language from database.
     * @param  string $langItemKey  - Specified key to get item.
     * @param  string $langItemType - Type of item (admin or public).
     * @param  integer $languageId   - Language id to get item.
     * @return VSEntity               - Language item.
     */
    public function getLangItem($langItemKey, $langItemType, $languageId)
    {
        if (empty($langItemKey) || empty($langItemType) || empty($languageId)) {
            throw new VSException(__METHOD__ . ' - Language item key, type, language id must be specified to get it');
        }

        $langItemData = $this->get(array(), array(
            $this->_fieldPrefix . 'key'          => $langItemKey,
            $this->_fieldPrefix . 'type'         => self::TYPE[$langItemType],
            $this->_fieldPrefix . 'languages_id' => $languageId,
        ));

        if (empty($langItemData)) {
            VSDebug::logError(__CLASS__ . '::' . __FUNCTION__ . ' - There is no item with specified id');
            return false;
        }

        $langItem                          = $this->_entity->init(current($langItemData));
        $this->_items[$langItem->getKey()] = $langItem;

        return $langItem;
    }

    /**
     * Set a value for a key of specific language & type.
     * @param  string  $key        - Key to set value.
     * @param  string  $value      - Value to set.
     * @param  integer $languageId - Language id to set the value.
     * @param  string  $langType   - Type of language (admin or public).
     */
    public function set($key, $value = '', $languageId = 0, $langType = '')
    {
        // Key is mandatory when setting value
        if (empty($key)) {
            throw new VSException(__METHOD__ . ' - Key must be specified to set language item');
        }

        // Double check language id & type
        if (empty($languageId)) {
            $languageId = $this->_languageId;
        }

        if (empty($langType)) {
            $langType = $this->_langType;
        }

        $langGroup = strstr($key, '_', true);
        $langItem  = $this->getLangItem($key, $langType, $languageId);

        // First processing the database
        // If this item not existed, insert it
        if (empty($langItem)) {
            $itemData = array(
                'languages_id' => $languageId,
                'group'        => $langGroup,
                'type'         => self::TYPE[$langType],
                'key'          => $key,
                'value'        => $value,
            );

            $langItemId = $this->add($itemData);

            if (empty($langItemId)) {
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình thêm dữ liệu cho language item',
                    'language_insert_item_error'
                );
            }
        } else {
            $langItem->setValue($value);
            $result = $this->update($langItem->getMappingData(), array($this->_primaryKey => $langItem->getId()));
            if ($result === false) {
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình cập nhật dữ liệu cho language item',
                    'language_update_item_error'
                );
            }
        }
        if (!$this->_writeFile($key, $value)) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình ghi dữ liệu cho language item vào file',
                'language_item_write_error'
            );
        }

        return true;
    }

    /**
     * Set value for a language item.
     * @param $key (string) - item key, must have language group prefix (Ex: global_).
     * @param $value (string) - value need to set for item.
     * @return boolean - TRUE or FALSE
     */
    protected function _writeFile($key, $value)
    {
        $langGroup = strstr($key, '_', true);
        try {
            $this->__loadFile($langGroup)->setString(null, $key, $value);
            $this->__loadFile($langGroup)->save();
        } catch (Exception $e) {
            VSDebug::logError($e->getMessage());
            return false;
        }

        return true;
    }

    /**
     * Load language item from file.
     * @param $group (string) - language group.
     * @return ConfigLite object - or null if error.
     */
    private function __loadFile($group)
    {
        if (!isset($this->__configs[$this->_languageId][$group])) {
            try {
                // Check if the languages code folder exist
                if (!file_exists($this->_langPath)) {
                    VSDir::create($this->_langPath);
                }

                $filePath                                    = $this->_langPath . $group . INI_EXT;
                $this->__configs[$this->_languageId][$group] = new ConfigLite($filePath);
            } catch (Exception $e) {
                throw new VSException(__METHOD__ . ' - ' . $e->getMessage());
            }
        }

        return $this->__configs[$this->_languageId][$group];
    }
}
