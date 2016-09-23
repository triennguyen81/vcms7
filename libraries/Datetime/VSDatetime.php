<?php
/**
 * Class VSDatetime
 */

require_once VS_VENDOR_PATH . 'Carbon' . DS . 'src' . DS . 'Carbon' . DS . 'Carbon' . PHP_EXT;
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Dates' . PHP_EXT;
use Carbon\Carbon;

class VSDatetime
{
    private static $__lang = null;

    public static function lang() {
        if(self::$__lang !== null) return self::$__lang;

        if(defined('VS_ADMIN'))
            self::$__lang = VSLanguageBackend::getInstance();
        else {
            self::$__lang = VSLanguageBackend::getInstance();
        }

        return self::$__lang;
    }

    public static function getHumanDiff($strTime = "") {
        $dt1 = new DateTime();
        $dt2 = new DateTime($strTime);

        // If time is not set
        if($dt2->format('U') == '-62170009600') return false;

        $interval = $dt1->diff($dt2);

        if($interval->y > 1) {
            return $interval->format(
                "%Y ".self::lang()->t('datetime_year',"năm")." ".
                self::lang()->t('datetime_ago',"trước")
            );
        }

        if($interval->y > 0) {
            $months = 12+$interval->format('%M');

            return $months." ".self::lang()->t('datetime_month',"tháng")." ".self::lang()->t('datetime_ago',"trước");
        }

        if($interval->d > 0) {
            return $interval->format('%a')." ".self::lang()->t('datetime_day',"ngày")." ".self::lang()->t('datetime_ago',"trước");
        }

        if($interval->h > 0) {
            return $interval->format('%H')." ".self::lang()->t('datetime_hour',"giờ")." ".self::lang()->t('datetime_ago',"trước");
        }

        if($interval->m > 0) {
            return $interval->format('%I')." ".self::lang()->t('datetime_minute',"phút")." ".self::lang()->t('datetime_ago',"trước");
        }

        return $interval->format('%S')." ".self::lang()->t('datetime_second',"giây")." ".self::lang()->t('datetime_ago',"trước");
    }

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

    public static function parseOutputDate($dateString = "") {
        try {
            $dt = self::createFromFormat("Y-m-d H:i:s",$dateString);
            $timestamp = $dt->getTimeStamp();
            if(empty($timestamp)) return '';
        }
        catch(Exception $e) {
            return '';
        }

        return date(VSSetting::s('datetime_date_input_format','d/m/Y'),$timestamp);
    }

    /**
     * Parse input date to yyyy-mm-dd.
     * @param  string $inputDate - The input date string.
     * @return string            - Date converted to format yyyy-mm-dd.
     */
    public static function parseInputDate($inputDate = "") {
        $inputDate = self::getDateString(VSSetting::s('datetime_date_input_format','d/m/Y'),$inputDate);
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
