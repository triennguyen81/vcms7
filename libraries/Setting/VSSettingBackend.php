<?php
/**
 * Class VSSettingBackend
 */

require_once VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT;

class VSSettingBackend extends VSModelBackend {
	protected $_tableName      = TABLE_PREFIX . 'settings';
	protected $_primaryKey     = 'settings_id';
	public static $__settings = array();
	private static $__cache     = array();
	private static $__instance = null;

	/**
	 * getInstance
	 * @return $instance
	 */
	public static function getInstance() {
		if (self::$__instance === null) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
		parent::__construct();
	}

	/**
	 * [take get setting value, auto set new if setting not exists]
	 * @param  [string] $groupKey [key of setting group]
	 * @param  [string] $key      [key of setting]
	 * @param  [string] $value    [value of setting]
	 * @param  [string] $module   [module class name, auto get follow by current module]
	 * @return [string]           [return value of setting]
	 */
	public static function take($groupKey, $key, $value, $module = '') {
		if (empty($groupKey)) {
			throw new Exception(__METHOD__ . ': Setting group key is empty.');
		}

		if (empty($key)) {
			throw new Exception(__METHOD__ . ': Setting key is empty.');
		}

		if (empty($value)) {
			throw new Exception(__METHOD__ . ': Setting value is empty.');
		}

		// search group key in array setting
		if (array_key_exists($groupKey, self::$__setting)) {
			// search key in array group key setting
			if (array_key_exists($key, self::$__setting[$groupKey])) {
				return self::$__setting[$groupKey][$key];
			}
		}

		foreach (self::$__setting as $k => $v) {
			// search group level 1
			if ($groupKey == $k) {
				if (array_key_exists($key, $v)) {
					return $v[$key];
				}
			}

			// search group level 2
			if (array_key_exists($groupKey, $v)) {
				if (array_key_exists($key, $v[$groupKey]) {
					return $v[$groupKey][$key];
				}
			}
		}

		$arrColumns = array('settings_setting_groups_id', 'settings_module_class', 'settings_value');
		$arrWhere = array('settings_key' => $key);
		$setting = self::$__instance->first($arrColumns, $arrWhere);

		if ($setting) {
			return $setting['settings_value'];
		}

		// get follow by current module
		if (empty($module)) {
			$module = VSRequest::vs(0);
		}

		$moduleDir = VS_SETTINGS_CACHE_PATH . $module . DS;

		if (file_exists($moduleDir)) {

		}
	}

	/*public static function processCall($method, $args) {
			// Added by Tony Nguyen
			$property = strtolower(substr($method, 3));
			$path     = VS_SETTINGS_CACHE_PATH . strtolower($property) . INI_EXT;

			if (substr($method, 0, 3) == 'get') {
				try {
					// Added by Tony Nguyen
					return self::load($property, $path)->get((!empty($args[1]) ? $args[1] : null), $args[0]);
				} catch (Exception $e) {
					return null;
				}
			}
			if (substr($method, 0, 3) == 'set') {
				try {
					self::load($property, $path)->set((!empty($args[2]) ? $args[2] : null), $args[0], $args[1]);
					self::load($property, $path)->save();
				} catch (Exception $e) {
					return null;
				}
			}
		}

		public static function load($key, $path) {
			if (!isset(self::$__settings[$key])) {
				try {
					self::$__settings[$key] = new ConfigLite($path);
				} catch (Exception $e) {
					VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - " . $e->getMessage() . ": " . __LINE__);
					return null;
				}
			}

			return self::$__settings[$key];
	*/
}
