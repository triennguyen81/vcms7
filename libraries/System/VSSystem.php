<?php
/**
 * Class VSSystem
 * Contain all system or common method.
 * @category Module
 * @package System
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, System 1.0
 */

require_once __DIR__ . DS . 'VSVersion' . PHP_EXT;
class VSSystem {
	public static function maintenance() {
		VSResponse::headerCode(503);
		include 'maintenance.php';
		exit();
	}

	/**
	 * Set PHP memory limit.
	 * @param  integer $size - In MB.
	 * @return string - Returns the old value on success, FALSE on failure.
	 */
	public static function setMemoryLimit($size = 0) {
		$size = intval($size);
		if(empty($size)) return false;

		return self::iniSet('memory_limit', $size.'M');
	}

	public static function iniSet($key = '', $value = '') {
		if(!self::hasFunction('ini_set')) return;

		return ini_set($key, $value);
	}

	/**
	 * Require file within VCMS.
	 *
	 * @param string $path
	 * @return void
	 */
	public static function requireFile($path = ''):void {
		$path = str_replace(['\\','/'], DS, $path);

		$fullPath = VS_ROOT_PATH.$path;

		if(!VSFile::exists($fullPath)) {
			throw new VSException(__METHOD__.' - File not found: '.$fullPath);
		}

		require_once $fullPath;
	}

	public static function hasMethod($object, $name)  {
		return method_exists($object, $name);
	}

	public static function hasClass($name = '') {
		return class_exists($name);
	}
	/**
	 * Check if system has function.
	 * @param  string  $name
	 * @return boolean
	 */
	public static function hasFunction($name = '') {
		return function_exists($name);
	}

	/**
	 * Initialize for system.
	 */
	public static function init() {
		// Initialize session
		VSSession::init();
		// Enable VSDebug (tracy)
		VSDebug::enable();
		VSAlert::load();
		// Register some process called when application shutdown
		register_shutdown_function('VSSystem::shutdown');
	}

	/**
	 * Get server info for both Windows and Linux
	 * @return [type] [description]
	 * @author phu.lv@vietsol.net
	 */
	public static function getServerLoad() {
		$load = array();
		if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
			$wmi        = new COM('Winmgmts://');
			$server     = $wmi->execquery('SELECT LoadPercentage FROM Win32_Processor');
			$cpu_num    = 0;
			$load_total = 0;
			foreach ($server as $cpu) {
				$cpu_num++;
				$load_total += $cpu->loadpercentage;
			}

			$load[] = round($load_total / $cpu_num);

		} else {
			$load = sys_getloadavg();
		}

		return $load[0];
	}
	/**
	 * Just moved from VSString. Didn't decided what to use it for yet.
	 */
	public static function ipAddress() {
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP')) {
			$ipaddress = getenv('HTTP_CLIENT_IP');
		} else if (getenv('HTTP_X_FORWARDED_FOR')) {
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		} else if (getenv('HTTP_X_FORWARDED')) {
			$ipaddress = getenv('HTTP_X_FORWARDED');
		} else if (getenv('HTTP_FORWARDED_FOR')) {
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		} else if (getenv('HTTP_FORWARDED')) {
			$ipaddress = getenv('HTTP_FORWARDED');
		} else if (getenv('REMOTE_ADDR')) {
			$ipaddress = getenv('REMOTE_ADDR');
		} else {
			$ipaddress = 'UNKNOWN';
		}

		return $ipaddress;
	}

	// Put some system process in this method
	public static function shutdown() {
		VSAlert::save();
	}

	/**
	 * Check if a variable is empty.
	 * @param  mixed  $var
	 * @return boolean
	 */
	public static function isEmpty($var = null) {
		return empty($var);
	}

	/**
	 * Check variable is null
	 * @param  mixed  $var
	 * @return boolean
	 */
	public static function isNull($var = null) {
		return is_null($var);
	}
}
