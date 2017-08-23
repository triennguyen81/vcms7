<?php
/**
 * Class VSSystem
 * Contain all system or common method.
 * @category Module
 * @package System
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSSystem
{
    /**
     * Get server info for both Windows and Linux
     * @return [type] [description]
     */
    public static function getServerLoad()
    {
        $load = array();
        if (stristr(PHP_OS, 'win')) {
            $wmi        = new COM("Winmgmts://");
            $server     = $wmi->execquery("SELECT LoadPercentage FROM Win32_Processor");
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
}
