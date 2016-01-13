<?php
/**
 * Class VSEntity
 */

class VSEntity {
	private static $__instance = null;
	public $Id = null;

	/**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct() {
	}

	public function getId() {
		return $this->Id;
	}

	public function setId($value) {
		$this->Id = $value;
	}

	/*public function __call($method, $args) {
			return self::processCall($method, $args);
		}

		public static function __callStatic($method, $args) {
			return self::processCall($method, $args);
		}

		public static function processCall($method, $args) {
			$fields = array('Id');
			if (substr($method, 0, 3) == 'get') {
				$field = str_replace('get', '', $method);
				if (!in_array($field, $fields)) {
					VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No GET method " . $method . ": " . __LINE__);
					return null;
				}
				return eval('$this->get' . $field . '();');
			}
			if (substr($method, 0, 3) == 'set') {
				$field = str_replace('set', '', $method);
				if (!in_array($field, $fields)) {
					VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No SET method " . $method . ": " . __LINE__);
					return null;
				}
				eval('$this->set' . $field . '(' . $args[0] . ');');
			}
	*/

	public function load($object = null, $className = '', $functionName = 'index') {
		if (empty($className)) {
			$className = VSString::getEntityName(get_class($object));
		}
		if (!empty($object)) {
			$calledClass = get_class($object);
			$vsController = VS . CONTROLLER;
			$vsModel = VS . MODEL;
			if (!empty($calledClass) && ($object instanceof $vsController == false) && ($object instanceof $vsModel == false)) {
				$error = 'The Entity should access from the Controller or Model';
				VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - " . $error . ": " . __LINE__);
				die($error);
			}
		}
		$moduleName = VSString::getModuleName($className);
		$paths = VSArray::getModulePaths($moduleName, $className);
		foreach ($paths as $value) {
			if (file_exists($value)) {
				//s($value);exit;
				$vs = new VSLoad($className, $value);
				$model = $vs->getInstance();
				if (method_exists($model, $functionName)) {
					//s($functionName);exit;
					$model->$functionName();
					//s($model);exit;
				}
				return $model;
			}
		}
		return null;
	}
}