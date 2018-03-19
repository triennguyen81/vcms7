<?php
/**
 * Class VSDebug
 * @category Library
 * @package Debug
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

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

// Added for kint alias
function ddd(...$vars)
{
    Kint::dump(...$vars);
    exit;
}
Kint::$aliases[] = 'ddd';

function vt(...$vars)
{
    if (empty($_GET['vstest'])) {
        return;
    }

    if (Kint::$enabled_mode !== false) {
        Kint::$enabled_mode = true;
    }

    Kint::dump(...$vars);
    exit;
}
Kint::$aliases[] = 'vt';
