<?php
/**
 * Class VSHelper
 */

class VSHelper
{
    public function __construct()
    {

    }

    public static function existClass($className)
    {
        $exists = false;
        $cn     = strtolower($className);
        $arr    = get_declared_classes();
        foreach ($arr as $c) {
            if ($cn === strtolower($c)) {
                //s($c);
                $exists = true;
                return $exists;
            }
        }
        return $exists;
    }
}
