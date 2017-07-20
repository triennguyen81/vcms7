<?php
/**
 * Class VSMail
 * @version   1.5
 * @link      http://github.com/eoghanobrien/php-simple-mail
 */

require_once VS_VENDOR_PATH . 'Mobile' . DS . 'Mobile_Detect' . PHP_EXT;

class VSMobile
{
	private static $__instance  = null;
	public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }
        return self::$__instance;
    }

	public function checkMobile(){
		$detect = new Mobile_Detect();
		if($detect->isMobile())
			return true;
		else
			return false;
	} 
}