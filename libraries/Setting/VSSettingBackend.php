<?php
/**
 * Class VSSettingBackend
 */

require_once VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT;

class VSSettingBackend extends VSModelBackend {
	protected $_tableName      = TABLE_PREFIX . 'settings';
	protected $_primaryKey     = 'settings_id';
	private static $__settings = array();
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

		$this->model      = VSSettingModel::getInstance();
		$this->groupModel = VSSettingGroupModel::getInstance();
	}

	/*public function __call($method, $args) {
			return self::processCall($method, $args);
		}

		public static function __callStatic($method, $args) {
			return self::processCall($method, $args);
	*/

	public static function key() {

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
