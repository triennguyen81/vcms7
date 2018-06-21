<?php
/**
 * Class VSLanguage
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSLanguage extends VSModelBackend
{
    const DEFAULT_LANGUAGE = 'vi';

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . 'languages';
    protected $_primaryKey  = 'languages_id';
    protected $_fieldPrefix = 'languages_';

    private $__langCode = '';
    private $__langType = '';
    private $__langPath = '';
    /**
     * Store cache language items of a page for editing on language edit mode.
     * @var array
     */
    private $__pageLanguageItems = array();

    /**
     * Application current language.
     * @var VSLanguageEntity
     */
    private $__language = null;

    private $_langItemModel = null;

    /**
     * Get page language item.
     * @return array
     */
    public function getPageLanguageItems() {
        return $this->__pageLanguageItems;
    }

    /**
     * Add language item to page languague item cache.
     * @param  string $key   - Language item key.
     * @param  string $value - Language item value.
     */
    public function addPageLanguageItem($key, $value) {
        $this->__pageLanguageItems[$key] = $value;
    }

    /**
     * Load current application language.
     * @return object - instance of public or admin language.
     */
    public static function loadLanguage() {
        // Make sure language type is public for public application
        if (!defined('VS_ADMIN')) {
            return VSLanguagePublic::getInstance();
        }

        return VSLanguageBackend::getInstance();
    }

    /**
     * Check if application language is default one.
     * @return boolean - True if it is default language.
     */
    public function isDefault() {
        if($this->__language->getCode() == VSSetting::s('global_language_default_public', VSLanguage::DEFAULT_LANGUAGE)) {
            return true;
        }

        return false;
    }

    /**
     * Get language by language code (vi, en).
     * @param  string $languageCode - specified code to get language.
     * @return VSLanguageEntity
     */
    public function getByCode($languageCode = '')
    {
        if(empty($languageCode)) return false;

        $languageData = $this->get(array(), array($this->_fieldPrefix . 'code' => $languageCode));

        if (empty($languageData)) {
            return false;
        }

        $this->_entity->init(current($languageData));
        $language                         = clone $this->_entity;
        $this->_items[$language->getId()] = $language;

        return $language;
    }

    /**
     * Set language code
     * @param  string $langCode - Language code value.
     */
    protected function _setLangCode($langCode = '')
    {
        $this->__langCode = strtolower($langCode);
    }

    /**
     * Set language type (admin or public).
     * @param  string $langType - Language type value.
     */
    protected function _setLangType($langType = '')
    {
        // Make default language type is admin if its setting value is empty
        if (empty($langType)) {
            $langType = 'admin';
        }
        // Make sure language type is public for public application
        if (!defined('VS_ADMIN')) {
            $langType = 'public';
        }

        $this->__langType = $langType;
    }

    /**
     * Get path of current language specified by language code.
     * @param  string $type - Language type admin or public.
     * @param  string $code - Code to get path.
     * @return string           - Path store language item files.
     */
    public static function getPath($code = '', $type = 'admin')
    {
        if (empty($code)) {
            throw new VSException(__METHOD__ . ' - Language code cannot be empty');
        }

        return VS_LANG_PATH . $type . DS . strtolower($code) . DS;
    }

    /**
     * Initialize application language
     */
    protected function _init()
    {
        if (!$this->__langCode || !$this->__langType) {
            throw new Exception(__CLASS__ . ' - Languages code & type must be set to init.');
        }

        if(!$this instanceof VSLanguagePublic && !$this instanceof VSLanguageBackend) {
            throw new VSException(__METHOD__.' - Illegal access, this function only called by VSLanguageBackend or VSLanguagePublic class.');
        }

        $this->__langPath = $this->getPath($this->__langCode, $this->__langType);
        // Load language item model
        $this->_itemModel = new VSLanguageItem();

        // Setting language path for language item
        $this->_itemModel->setLangPath($this->__langPath);
        // Getting language by code
        $this->__language = $this->getByCode($this->__langCode);
        // Set language id for language item to pull data later
        $this->_itemModel->setLanguageId($this->__language->getId());
        // Set language type for language item to pull data later
        $this->_itemModel->setLangType($this->__langType);
    }

    /**
     * Get current language.
     * @return VSLanguageEntity
     */
    public function getLanguage()
    {
        return $this->__language;
    }

    /**
     * Remove an item of current language.
     * @param  string $key - Specified key to remove.
     * @return boolean  - True if success.
     */
    public function removeItem($key)
    {
        return $this->_itemModel->removeKey($key);
    }

    /**
     * Get a language string, this function will automatically set value if this language string have not been saved.
     * @param $key (string) - item key, must have language group prefix (Ex: global_).
     * @param $defaultValue (string) - if no string stored, just return default value and save it.
     * @return string - language string or default value.
     */
    public function t($key = '', $defaultValue = '')
    {
        if (empty($this->_itemModel)) {
            throw new VSException(__METHOD__ . ' - Language item model isn\'t loaded');
        }

        $text = $this->_itemModel->getText($key, $defaultValue);

        $admin = VSAdmin::getInstance()->getAuthenticated();
        if(null !== $admin && $admin->mode() == 'language'
        && VSSetting::s('admin_language_mode_listing_item', 1) == 1) $this->addPageLanguageItem($key, $text);

        return $text;
    }

    public function set($key, $value = '')
    {
        if (empty($key)) {
            throw new VSException(__METHOD__ . ' - Key must be specified to set language item');
        }
        return $this->_itemModel->set($key, $value);
    }

    /**
     * Make an array of VSLanguageEntity to an array with language code is array keys.
     * @param  array  $languages
     * @return array - List of VSLanguageEntity with array keys is language code.
     */
    public function makeArrayKeyByCode($languages = []) {
        $results = [];
        foreach($languages as $language) {
            $results[$language->getCode()] = $language;
        }

        return $results;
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

        $data = $this->get(array(), $condition, 'ORDER BY ' . $this->_primaryKey);
        $languages = $this->parseEntities($data);

        return $languages;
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
