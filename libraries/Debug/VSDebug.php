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
        Debugger::enable(Debugger::PRODUCTION, VS_LOGS_PATH);
    }
}
