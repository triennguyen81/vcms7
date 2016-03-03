<?php
/**
 * Class VSLanguageItem
 */

class VSLanguageItem extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'lang_items';
    protected $_primaryKey = 'lang_items_id';
    protected $_fieldPrefix = 'lang_items_';

    protected $_items = array();
    private $__configs = array();

    protected $_languageId = 0;
    protected $_langType = "";
    protected $_langPath = "";

    public function __construct()
    {
        parent::__construct();
        $this->_entity = clone VSEntity::getInstance()->load($this);
    }

    public function setLangType($langType) {
        $this->_langType = $langType;
    }

    public function setLanguageId($languageId)
    {
        $this->_languageId = $languageId;
    }

    public function setLangPath($langPath) {
        $this->_langPath = $langPath;
    }

    public function removeKey($key) {
        if(empty($key) || empty($this->_languageId) || empty($this->_langType)) {
            throw new VSException("Language id, group, type, key must be specified to get its lang items");
        }

        $langGroup = strstr($key,"_",true);

		$this->__loadLanguageFile($langGroup)->remove(null, $key);
		$this->__loadLanguageFile($langGroup)->save();

        $langItemData = $this->get(array(),array(
            $this->_fieldPrefix."key" => $key,
            $this->_fieldPrefix."languages_id" => $this->_languageId,
            $this->_fieldPrefix."type"  => $this->_langType,
            $this->_fieldPrefix."group" => $langGroup
        ));

        if(!empty($langItemData)) {
            $langItem = $this->_entity->init(current($langItemData));
            if(!$this->delete($langItem->getId())) {
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình xoá language item',
                    'language_delete_item_error'
                );
            }
        }

		return true;
    }

    public function insertItem($data = array()) {
        $langItem = clone $this->_entity->init($data);
        $langItemId = $this->insert($langItem->getMappingData());

        if(empty($langItemId)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while inserting language item: ".__LINE__);
            return;
        }

        $this->_items[$langItem->getKey()] = $langItem;

        return $langItemId;
    }

    public function getItems($languageId, $langType, $langGroup) {
        if(empty($languageId) || empty($langGroup) || is_null($langType)) {
            throw new VSException(__METHOD__." - Language id, group, type must be specified to get its lang items");
        }

        $langItemsData = $this->get(array(),array(
            $this->_fieldPrefix."languages_id" => $languageId,
            $this->_fieldPrefix."group"        => $langGroup,
            $this->_fieldPrefix."type"         => $langType=='admin'?0:1,
        ));

        // Set all items to array
        $items = array();
        if(!empty($langItemsData)) {
            foreach($langItemsData as $langItemData) {
                $langItem = clone $this->_entity->init($langItemData);
                $items[$langItem->getKey()] = $langItem;
            }
            $this->_items = array_merge($items, $this->_items);
        }

        return $items;
    }

    public function getText($key,$defaultValue="") {
        if (empty($key)) {
			VSDebug::log(__METHOD__." - no key specified to get lang item: " . __LINE__);
            VSDebug::log("Returning default value: ".$defaultValue);
			return $defaultValue;
		}

        $langGroup = strstr($key,"_",true);
        try {
			$value = $this->__loadLanguageFile($langGroup)->getString(null, $key);
		} catch (Exception $e) {
			VSDebug::log(__METHOD__." - " . $e->getMessage() . ": " . __LINE__);
			$value = null;
		}

        if(!empty($value)) {
            // Double check to make sure data is in database
            if(!isset($this->_items[$key])) {
                // Key not exist in items array? Getting it from database
                $items = $this->getItems($this->_languageId, $this->_langType, $langGroup);
                // Check key again
                if(!isset($items[$key])) {
                    $itemData = array(
                        $this->_fieldPrefix.'languages_id' => $this->_languageId,
                        $this->_fieldPrefix.'group' => $langGroup,
                        $this->_fieldPrefix.'type'  => $this->_langType,
                        $this->_fieldPrefix.'key'   => $key,
                        $this->_fieldPrefix.'value' => empty($value)?$defaultValue:$value
                    );

                    $this->insertItem($itemData);
                }
            }

            return $value;
        }

        if(!isset($this->_items[$key])) {
            $items = $this->getItems($this->_languageId, $this->_langType, $langGroup);
            // Check key again
            if(!isset($items[$key])) {
                $itemData = array(
                    $this->_fieldPrefix.'languages_id' => $this->_languageId,
                    $this->_fieldPrefix.'group' => $langGroup,
                    $this->_fieldPrefix.'type'  => $this->_langType,
                    $this->_fieldPrefix.'key'   => $key,
                    $this->_fieldPrefix.'value' => $defaultValue;
                );

                $this->insertItem($itemData);
                $value = $defaultValue;
            }
            else {
                $value = $this->_items[$key]->getValue();

            }
        }
        else {
            $value = $this->_items[$key]->getValue();
        }

        $this->_writeFile($key, $value);
        return $value;
    }

    public function getLangItem($langItemKey,$langItemType,$languageId) {
        if(empty($langItemKey) || empty($langItemType) || empty($languageId)) {
            throw new VSException(__METHOD__." - Language item key, type, language id must be specified to get it");
        }

        $langItemData = $this->get(array(),array(
            $this->_fieldPrefix.'key' => $langItemKey,
            $this->_fieldPrefix.'type'=> $langItemType=='admin'?0:1,
            $this->_fieldPrefix.'languages_id' => $languageId
        ));

        if(empty($langItemData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There is no item with specified id");
            return false;
        }

        $langItem = $this->_entity->init(current($langItemData));
        $this->_items[$langItem->getKey()] = $langItem;

        return $langItem;
    }

    public function set($languageId,$langType,$key,$value="") {
        if(empty($key) || empty($languageId) || empty($langType)) {
            throw new VSException(__METHOD__." - Key must be specified to set language item");
        }

        $langGroup = strstr($key,"_",true);
        $langItem = $this->getLangItem($key,$langType,$languageId);

        // If this item not existed, insert it
        if(empty($langItem)) {
            $itemData = array(
                $this->_fieldPrefix.'languages_id' => $languageId,
                $this->_fieldPrefix.'group' => $langGroup,
                $this->_fieldPrefix.'type'  => $langType=='admin'?0:1,
                $this->_fieldPrefix.'key'   => $key,
                $this->_fieldPrefix.'value' => $value
            );
// ddd($itemData);
            $langItemId = $this->insertItem($itemData);

            if(empty($langItemId)) {
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình thêm dữ liệu cho language item",
                    'language_insert_item_error'
                );
            }
        }
        else {
            $langItem->setValue($value);
            $result = $this->update($langItem->getMappingData(),array($this->_primaryKey => $langItem->getId()));
            if($result===false) {
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình cập nhật dữ liệu cho language item",
                    'language_update_item_error'
                );
            }
        }

        if(!$this->_writeFile($key, $value)) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình ghi dữ liệu cho language item vào file",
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
	protected function _writeFile($key, $value) {
		$langGroup = strstr($key,"_",true);

		try {
			$this->__loadLanguageFile($langGroup)->setString(null, $key, $value);
			$this->__loadLanguageFile($langGroup)->save();
		} catch (Exception $e) {
			VSDebug::log(__METHOD__." - " . $e->getMessage() . ": " . __LINE__);
			return false;
		}

		return true;
	}

    /**
	 * Load language item from file.
	 * @param $group (string) - language group.
	 * @return ConfigLite object - or null if error.
	 */
	private function __loadLanguageFile($group) {
		if (!isset($this->__configs[$group])) {
			try {
				// Check if the languages code folder exist
				if (!VSFile::exists($this->_langPath)) {
					VSDir::create($this->_langPath);
				}

				$filePath = $this->_langPath . $group . INI_EXT;
				$this->__configs[$group] = new ConfigLite($filePath);
			} catch (Exception $e) {
				throw new Exception(__METHOD__." - " . $e->getMessage());
			}
		}

		return $this->__configs[$group];
	}
}
