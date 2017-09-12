<?php
/**
 * Class VSThemeLoader.
 * This class go together with themes to differentiate loading for global parts or home page.
 * @category Theme
 * @package Theme
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSThemeLoader {
	private static $__instance;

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

	private function __construct() {
	}

	public function globalLoad($controller) {
	}

	public function home($controller) {
		echo $a = ('<h1>Welcome to VCMS. VCMS Version 7.5  was installed success</h1>');
	}

}
