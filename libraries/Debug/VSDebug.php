<?php
/**
 * Class VSDebug
 */

require_once 'phar://' . VS_VENDOR_PATH . 'tracy' . DS . 'tracy.phar';
use Tracy\Debugger;

class VSDebug
{
    public static function enable()
    {
        if (!VSDir::exists(VS_LOGS_PATH)) {
            @mkdir(VS_LOGS_PATH, 0755, true);
        }

        if (DEBUG_BAR) {
            Debugger::enable(Debugger::DEVELOPMENT, VS_LOGS_PATH);
        } else {
            error_reporting(0);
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
