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
        foreach (get_declared_classes() as $c) {
            if ($cn === strtolower($c)) {
                $exists = true;
                return $exists;
            }
        }
        return $exists;
    }
}
