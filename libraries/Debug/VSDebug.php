<?php
/**
 * @Name VSDebug
 */

include NETTE_TRACY_PATH;
use Tracy\Debugger;

class VSDebug
{
    public function __construct()
    {
        Debugger::enable(Debugger::DETECT, VS_LOGS_PATH);
    }
}
