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

    public static function parseInputDate(&$inputDate) {
        $inputDate = VSDatetime::getDateString(VSSetting::s('datetime_date_format','d/m/Y'),$inputDate);
        return $inputDate;
    }

    /**
     * Get date time string with format yyyy-mm-dd H:i:s (standard date format of database)
     * @param $format (string) - a format to create from format of DateTime
     * @param $time (string) - string value of date time.
     * @param $tz (DateTimeZone) - DateTimeZone PHP object.
     * @return string - date format, null string if false.
     */
    public static function getDateTimeString($format, $time, $tz = null) {
        try {
            return self::createFromFormat($format,$time,$tz)->toDateTimeString();
        }
        catch(Exception $e) {
            return '';
        }
    }

    /**
     * Getting date string with format yyyy-mm-dd (standard date format of database)
     * @param $format (string) - a format to create from format of DateTime
     * @param $time (string) - string value of date time.
     * @param $tz (DateTimeZone) - DateTimeZone PHP object.
     * @return string - date format, null string if false.
     */
    public static function getDateString($format, $time, $tz = null) {
        try {
            return self::createFromFormat($format,$time,$tz)->toDateString();
        }
        catch(Exception $e) {
            return '';
        }
    }

    public static function createFromFormat($format, $time, $tz = null) {
        return Carbon::createFromFormat($format, $time, $tz);
    }
}
