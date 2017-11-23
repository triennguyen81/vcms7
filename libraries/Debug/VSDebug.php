<?php
/**
 * Class VSDebug
 * @category Library
 * @package Debug
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

if(TRACY_USE_PHAR) require_once 'phar://' . VS_VENDOR_PATH . 'tracy' . DS . 'tracy.phar';
else require_once VS_VENDOR_PATH . 'tracy' . DS . 'src'.DS.'tracy'.PHP_EXT;

use Tracy\Debugger;

class VSDebug
{
    /**
     * Enable VSDebug.
     */
    public static function enable()
    {
        if (!VSDir::exists(VS_LOGS_PATH)) {
            VSDir::make(VS_LOGS_PATH);
        }

        if (DEBUG_BAR) {
            Debugger::enable(Debugger::DEVELOPMENT, VS_LOGS_PATH);
        } else {
            error_reporting(0);
            Debugger::enable(Debugger::PRODUCTION, VS_LOGS_PATH);
        }
    }

    public static function hide() {
        error_reporting(0);
        Debugger::enable(Debugger::PRODUCTION, VS_LOGS_PATH);
    }

    public static function log($string)
    {
        Debugger::fireLog($string);
        Debugger::log($string);
    }

    public static function logError($string)
    {
        Debugger::log($string, Debugger::ERROR);
    }

    public static function startTimer($string = '')
    {
        Debugger::timer($string);
    }

    public static function endTimer($string = '')
    {
        echo Debugger::timer($string);
    }
}
