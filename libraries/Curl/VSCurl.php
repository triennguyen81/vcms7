<?php
/**
 * Class VSCurl
 */

require_once VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'Curl' . PHP_EXT;
require_once VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'MultiCurl' . PHP_EXT;
require_once VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'CaseInsensitiveArray' . PHP_EXT;

class VSCurl {
	private static $__instance = null;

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
}
