<?php
/**
 * Class VSDebug
 */

include DEBUG_LIBS_PATH;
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

    public static function log($string)
    {
        if (VSConfig::getDebug('debug')) {
            Debugger::log($string);
        }
    }
}
