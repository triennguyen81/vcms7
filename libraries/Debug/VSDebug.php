<?php
/**
 * Class VSDebug
 */

include VS_VENDOR_PATH . 'tracy' . DS . 'src' . DS . 'tracy' . PHP_EXT;
use Tracy\Debugger;

class VSDebug
{
    public function __construct()
    {
        if (DEBUG_BAR) {
            Debugger::enable(Debugger::DEVELOPMENT, VS_LOGS_PATH);
        } else {
            Debugger::enable(Debugger::PRODUCTION, VS_LOGS_PATH);
        }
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
