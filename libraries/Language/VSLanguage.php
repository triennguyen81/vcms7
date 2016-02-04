<?php
/**
 * Class VSLanguage
 */

class VSLanguage extends VSModelBackend {
	protected $_tableName = TABLE_PREFIX."languages";
    protected $_primaryKey = "languages_id";
	protected $_fieldPrefix = "languages_";

	private $__langCode = "";
	private $__langType = "";
	private $__langPath = "";
	private $__language = null;
	protected $_languages = array();

	private $_langItemModel = null;

	public function getLanguageByCode($languageCode = "") {
		$languageData = $this->get(array(),array($this->_fieldPrefix."code" => $languageCode));

		if(empty($languageData)) {
			VSDebug::log(__CLASS__."::".__FUNCTION__." - There is no language by specified code: ".__LINE__);
			return;
		}

		$this->_entity->init(current($languageData));
		$language = clone $this->_entity;
		$this->_languages[$language->getId()] = $language;

		return $language;
	}

	protected function _setLangCode($langCode = "") {
		$this->__langCode = strtolower($langCode);
	}

	protected function _setLangType($langType = "") {
		if (empty($langType)) {
			$langType = "admin";
		}

		$this->__langType = $langType;
	}

	protected function _init() {
		if (!$this->__langCode || !$this->__langType) {
			throw new Exception(__CLASS__ . " - Languages code & type must be set to init");
		}
		$this->__langPath = VS_LANG_PATH . $this->__langType . DS . strtolower($this->__langCode) . DS;
		// Load language item model
		$this->_langItemModel = VSModel::getInstance()->load($this,"VSLanguageItem");
		// Setting language path for language item
		$this->_langItemModel->setLangPath($this->__langPath);
		// Getting language by code
		$this->__language = $this->getLanguageByCode($this->__langCode);
		// Set language id for language item to pull data later
		$this->_langItemModel->setLanguageId($this->__language->getId());
		// Set language type for language item to pull data later
		$this->_langItemModel->setLangType($this->__langType);
	}

	public function __construct() {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this,'VSLanguageEntity');
	}

	public function remove($key) {
		return $this->_langItemModel->removeKey($key);
	}

	/**
	 * Get a language string, this function will automatically set value if this language string have not been saved.
	 * @param $key (string) - item key, must have language group prefix (Ex: global_).
	 * @param $defaultValue (string) - if no string stored, just return default value and save it.
	 * @return string - language string or default value.
	 */
	public function t($key = "", $defaultValue = "") {
		if(empty($this->_langItemModel)) {
			throw new Exception(__CLASS__."::".__FUNCTION__." - Language item model isn't loaded");
		}
		return $this->_langItemModel->getItemValue($key,$defaultValue);
	}

	public function set($key, $value = "") {
		if(empty($key)) {
			throw new Exception(__CLASS__."::".__FUNCTION__." - Key must be specified to set language item");
		}

		return $this->_langItemModel->set($this->__language->getId(),$this->__langType,$key,$value);
	}
}
