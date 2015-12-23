<?php
/**
 * Class VSDebug
 */

include DEBUG_LIBS_PATH;
include VARDUMP_LIBS_PATH;
use Tracy\Debugger;

class VSDebug
{
    public function __construct()
    {
        if (VSConfig::getDebug('debug')) {
            Debugger::enable(Debugger::DEVELOPMENT, VS_LOGS_PATH);
        } else {
            Debugger::enable(Debugger::PRODUCTION, VS_LOGS_PATH);
        }
    }

    public function varDump($var)
    {
        d($var);
    }

    public static function log($string)
    {
        Debugger::log($string);
    }
}
