<?php
/**
 * Class VSLanguage
 * @author BabyWolf (Tony Nguyen)
 */

class VSLanguage extends VSModelBackend {
	protected $_tableName = TABLE_PREFIX."languages";
    protected $_primaryKey = "languages_id";
	protected $_fieldPrefix = "languages_";

	private $__langCode = "";
	private $__langType = "";
	private $__langPath = "";
	private $__language = null;

	private $_langItemModel = null;

	public static function display() {
		$params = func_get_args();
        $body = array_shift($params);
        $hasPermTag = strpos($body,"<hasperm>");

        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        $adminMode = VSSession::get('admin_mode');
        $result = true;
		$result = "";
        foreach($params as $path) {
            if($adminMode == 'permission') {
                $result .= '<a title="'.VSLanguageBackend::getInstance()->t('global_add_permission',"Thiết lập tính năng này vào phân quyền").
                '" href="'.BASE_URL.BASE_ADMIN.'?vs=permission/add&path='.$path.'&url='.VSRequest::vs().'"><i class="text-red fa fa-unlock-alt"></i></a> ';
                // echo str_replace("{ var }",$str, $body), PHP_EOL;
            }
            else { $result = $admin->hasPermission($path); }
        }
		// If user has permission and admin mode is not permission, just output body
        if($result===true && $adminMode !== 'permission') {
            $str = str_replace(arrray('<hasperm>','</hasperm>'),"",$body);
            echo "{$str}", PHP_EOL;
			return;
        }
		if($hasPermTag)
			echo preg_replace("/<hasperm>(.*)<\/hasperm>/",$result,$body), PHP_EOL;
		else echo $result,PHP_EOL;
	}

	public function getLanguageByCode($languageCode = "") {
		$languageData = $this->get(array(),array($this->_fieldPrefix."code" => $languageCode));

		if(empty($languageData)) {
			return false;
		}

		$this->_entity->init(current($languageData));
		$language = clone $this->_entity;
		$this->_items[$language->getId()] = $language;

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

	private function __getLangPath($langCode="") {
		if(empty($langCode)) throw new VSException(__METHOD__." - Language code cannot be empty");

		return VS_LANG_PATH . $this->__langType . DS . strtolower($langCode) . DS;
	}

	protected function _init() {
		if (!$this->__langCode || !$this->__langType) {
			throw new Exception(__CLASS__ . " - Languages code & type must be set to init");
		}
		$this->__langPath = $this->__getLangPath($this->__langCode);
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

	public function getLanguage() {
		return $this->__language;
	}

	public function __construct() {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this);
	}

	public function removeItem($key) {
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
			throw new VSException(__METHOD__." - Language item model isn't loaded");
		}
		return $this->_langItemModel->getText($key,$defaultValue);
	}

	public function set($key, $value = "") {
		if(empty($key)) {
			throw new VSException(__METHOD__." - Key must be specified to set language item");
		}

		return $this->_langItemModel->set($key,$value);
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
