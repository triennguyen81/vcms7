<?php
/**
 * Class VSLanguage
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSLanguage extends VSModelBackend
{
    const DEFAULT_LANGUAGE = 'vi';

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "languages";
    protected $_primaryKey  = "languages_id";
    protected $_fieldPrefix = "languages_";

    private $__langCode = "";
    private $__langType = "";
    private $__langPath = "";
    private $__language = null;

    private $_langItemModel = null;

    public function getLanguageByCode($languageCode = "")
    {
        $languageData = $this->get(array(), array($this->_fieldPrefix . "code" => $languageCode));

        if (empty($languageData)) {
            return false;
        }

        $this->_entity->init(current($languageData));
        $language                         = clone $this->_entity;
        $this->_items[$language->getId()] = $language;

        return $language;
    }

    protected function _setLangCode($langCode = "")
    {
        $this->__langCode = strtolower($langCode);
    }

    protected function _setLangType($langType = "")
    {
        if (empty($langType)) {
            $langType = "admin";
        }

        if (!defined("VS_ADMIN")) {
            $langType = "public";
        }

        $this->__langType = $langType;
    }

    private function __getLangPath($langCode = "")
    {
        if (empty($langCode)) {
            throw new VSException(__METHOD__ . " - Language code cannot be empty");
        }

        return VS_LANG_PATH . $this->__langType . DS . strtolower($langCode) . DS;
    }

    protected function _init()
    {
        if (!$this->__langCode || !$this->__langType) {
            throw new Exception(__CLASS__ . " - Languages code & type must be set to init");
        }
        $this->__langPath = $this->__getLangPath($this->__langCode);
        // Load language item model
        $this->_langItemModel = clone VSModel::getInstance()->load($this, "VSLanguageItem");
        // Setting language path for language item
        $this->_langItemModel->setLangPath($this->__langPath);
        // Getting language by code
        $this->__language = $this->getLanguageByCode($this->__langCode);
        // Set language id for language item to pull data later
        $this->_langItemModel->setLanguageId($this->__language->getId());
        // Set language type for language item to pull data later
        $this->_langItemModel->setLangType($this->__langType);
    }

    public function getLanguage()
    {
        return $this->__language;
    }

    public function removeItem($key)
    {
        return $this->_langItemModel->removeKey($key);
    }

    /**
     * Get a language string, this function will automatically set value if this language string have not been saved.
     * @param $key (string) - item key, must have language group prefix (Ex: global_).
     * @param $defaultValue (string) - if no string stored, just return default value and save it.
     * @return string - language string or default value.
     */
    public function t($key = "", $defaultValue = "")
    {
        if (empty($this->_langItemModel)) {
            throw new VSException(__METHOD__ . " - Language item model isn't loaded");
        }
        return $this->_langItemModel->getText($key, $defaultValue);
    }

    public function set($key, $value = "")
    {
        if (empty($key)) {
            throw new VSException(__METHOD__ . " - Key must be specified to set language item");
        }
        return $this->_langItemModel->set($key, $value);
    }

    /**
     * Get all languages.
     * @param  boolean $active - Flag to get active language or not.
     * @return array         - List of languages (instance of VSLanguageEntity).
     */
    public function getAll($active = false)
    {
        $condition = array();
        if ($active) {
            $condition = array($this->_fieldPrefix . 'status' => 1);
        }

        $languagesData = $this->get(array(), $condition, "ORDER BY " . $this->_primaryKey);
        foreach ($languagesData as $k => $v) {
            $languageItem                         = clone $this->_entity->init($v);
            $this->_items[$languageItem->getId()] = $languageItem;
        }

        return $this->_items;
    }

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

        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
