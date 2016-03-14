<?php
/**
 * Class VSDatetime
 */

require_once VS_VENDOR_PATH . 'Carbon' . DS . 'src' . DS . 'Carbon' . DS . 'Carbon' . PHP_EXT;
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Dates' . PHP_EXT;
use Carbon\Carbon;

class VSDatetime
{
    public function __construct()
    {
    }

    public static function getYearNow()
    {
        return Carbon::now()->year;
    }

    public static function getMonthNow()
    {
        return Carbon::now()->month;
    }

    public static function getDayNow()
    {
        return Carbon::now()->day;
    }

    public static function getNowPath()
    {
        return self::getYearNow() . DS . self::getMonthNow() . DS . self::getDayNow();
    }
}
