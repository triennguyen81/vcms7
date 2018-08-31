<?php
/**
 * Class VSDateTime
 * @category Library
 * @package DateTime
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, DateTime 1.0
 */

use Carbon\Carbon;

class VSDateTime extends DateTime
{
    const DB_DATE     = 'Y-m-d';
    const DB_DATETIME = 'Y-m-d H:i:s';

    private static $__instance = null;
    private static $__dto      = null;

    /**
     * VSModel could not initialize VSLanguage in its constructor because VSLanguage extends this class.
     * Initialize in constructor will make error because of overload by recursion.
     * This why we declare private property here without double low hyphen and use get magic method to initialize it.
     * @var VSLanguage
     */
    private $lang = null;

    public function toWeekDay() {
        return $this->lang->t(
            'datetime_weekday_'.VSString::toLower($this->format('N')),
            $this->format('D')
        );
    }

    public function diff($dt, $absolute = NULL) {
        $dti = parent::diff($dt, $absolute);

        return VSDateTimeInterval::create($dti);
    }

    public function getDay() {
        return $this->format('d');
    }

    public function getMonth() {
        return $this->format('m');
    }

    public function getYear() {
        return $this->format('Y');
    }

    public function __toString()
    {
        return $this->format(self::DB_DATETIME);
    }

    /**
     * Display date.
     * @return string - Display date with format.
     */
    public function displayDate()
    {
        return $this->format($this->lang()->t('datetime_format_input_date', 'd/m/Y'));
    }

    /**
     * Add day of this instance.
     * @param  integer $day - Number of day to add.
     */
    public function addDay($day = 0)
    {
        $this->add(new DateInterval('P' . intval($day) . 'D'));

        return $this;
    }

    /**
     * Subtract day of this instance.
     * @param  integer $day - Number of day to subtract
     * @return VSDateTime
     */
    public function subtractDay($day = 0)
    {
        $this->sub(new DateInterval('P' . intval($day) . 'D'));

        return $this;
    }

    /**
     * Get begin time point of current month.
     * @param  string $month - Month with format Y-m. If not specified, it will be default with the current month.
     * @return VSDateTime - Beginning point of current month (yyyy-mm-01 00:00:00).
     */
    public static function startOfMonth($month = null) {
        if (null === $month) {
            $time = self::create();
        } else {
            $time = self::createFromFormat('Y-m', $month);
        }

        $beginTime = self::create($time->format('Y') . '-' . $time->format('m') . '-01 00:00:00');

        return $beginTime;
    }

    /**
     * Get last day of specified month.
     * @param  string $month - Month with format Y-m. If not specified, get last day of current month.
     * @return VSDateTime - Last day of specified month.
     */
    public static function lastDayOfMonth($month = null)
    {
        if (null === $month) {
            $time = self::create();
        } else {
            $time = self::createFromFormat('Y-m', $month);
        }

        $currentMonth = $time->format('m');
        $currentYear  = $time->format('Y');

        if (12 == $currentMonth) {
            $year      = intval($currentYear) + 1;
            $nextMonth = 1;
        } else {
            $year      = $currentYear;
            $nextMonth = intval($currentMonth) + 1;
        }

        $firstDayOfNextMonth = self::create($year . '-' . $nextMonth . '-01 00:00:00');
        $lastTime            = $firstDayOfNextMonth->format('U') - 1;
        $lastDay             = self::createFromFormat('U', $lastTime);

        return $lastDay;
    }

    public static function create($time = "now", $timeZone = null)
    {
        return new self($time, $timeZone);
    }

    public static function lang()
    {
        if (self::$__lang !== null) {
            return self::$__lang;
        }

        self::$__lang = VSLanguage::loadLanguage();

        return self::$__lang;
    }

    /**
     * Creates a DateTimeZone from a string, DateTimeZone or integer offset.
     * @param DateTimeZone|string|int|null $object
     * @throws InvalidArgumentException
     * @return DateTimeZone
     */
    protected static function safeCreateDateTimeZone($object)
    {
        if ($object === null) {
            // Don't return null... avoid Bug #52063 in PHP <5.3.6
            return new DateTimeZone(date_default_timezone_get());
        }

        if ($object instanceof DateTimeZone) {
            return $object;
        }

        if (is_numeric($object)) {
            $timezone_offset = $object * 3600;
            $tzName          = timezone_name_from_abbr(null, $timezone_offset, true);

            if ($tzName === false) {
                throw new InvalidArgumentException('Unknown or bad timezone (' . $object . ')');
            }

            $object = $tzName;
        }

        $tz = @timezone_open((string) $object);

        if ($tz === false) {
            throw new InvalidArgumentException('Unknown or bad timezone (' . $object . ')');
        }

        return $tz;
    }

    /**
     * Get human readable different of time from now.
     * @param  string $strTime - Time to compare from now.
     * @return string          - String of human readable difference.
     */
    public static function getHumanDiff($strTime = "")
    {
        $dt1 = new DateTime();
        $dt2 = new DateTime($strTime);

        // If time is not set
        if ($dt2->format('U') == '-62170009600') {
            return false;
        }

        $interval = $dt1->diff($dt2);

        if ($interval->y > 1) {
            return $interval->format(
                "%Y " . self::lang()->t('datetime_year', "năm") . " " .
                self::lang()->t('datetime_ago', "trước")
            );
        }

        if ($interval->y > 0) {
            $months = 12 + $interval->format('%M');

            return $months . " " . self::lang()->t('datetime_month', "tháng") . " " . self::lang()->t('datetime_ago', "trước");
        }

        if ($interval->d > 0) {
            return $interval->format('%a') . " " . self::lang()->t('datetime_day', "ngày") . " " . self::lang()->t('datetime_ago', "trước");
        }

        if ($interval->h > 0) {
            return $interval->format('%H') . " " . self::lang()->t('datetime_hour', "giờ") . " " . self::lang()->t('datetime_ago', "trước");
        }

        if ($interval->m > 0) {
            return $interval->format('%I') . " " . self::lang()->t('datetime_minute', "phút") . " " . self::lang()->t('datetime_ago', "trước");
        }

        return $interval->format('%S') . " " . self::lang()->t('datetime_second', "giây") . " " . self::lang()->t('datetime_ago', "trước");
    }

    /**
     * Create today VSDateTime object started at 00:00:00.
     * @return VSDateTime
     */
    public static function createTodayAtStartTime()
    {
        return self::create()->setTime(0, 0, 0);
    }

    /**
     * Create an instance from DateTime object.
     * @param  DateTime $dt
     * @return static
     */
    public static function instance(DateTime $dt)
    {
        return new static($dt->format('Y-m-d H:i:s.u'), $dt->getTimeZone());
    }

    public function __construct($time = "now", $timeZone = null)
    {
        parent::__construct($time, $timeZone);
        $this->lang = VSLanguage::loadLanguage();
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

    public static function getStartWeek()
    {
        $day = date('w');
        return date(self::DB_DATE, strtotime('-' . $day . ' days'));
    }

    public static function getEndWeek()
    {
        $day = date('w');
        return date(self::DB_DATE, strtotime('+' . (6 - $day) . ' days'));
    }

    public static function getNowPath()
    {
        return self::getYearNow() . DS . self::getMonthNow() . DS . self::getDayNow();
    }

    public static function parseOutputDate($dateString = "")
    {
        try {
            $dt        = self::createFromFormat(self::DB_DATETIME, $dateString);
            $timestamp = $dt->getTimeStamp();
            if (empty($timestamp) || $timestamp < 0) {
                return '';
            }

        } catch (Exception $e) {
            return '';
        }

        return date(VSSetting::s('datetime_date_input_format', 'd/m/Y'), $timestamp);
    }

    /**
     * Parse input date to yyyy-mm-dd.
     * @param  string $inputDate - The input date string.
     * @return string            - Date converted to format yyyy-mm-dd.
     */
    public static function parseInputDate($inputDate = "")
    {
        $inputDate = self::getDateString(VSSetting::s('datetime_date_input_format', 'd/m/Y'), $inputDate);
        return $inputDate;
    }

    public function toDateTimeString()
    {
        return $this->format(self::DB_DATETIME);
    }

    /**
     * Get date time string with format yyyy-mm-dd H:i:s (standard date format of database)
     * @param $format (string) - a format to create from format of DateTime
     * @param $time (string) - string value of date time.
     * @param $tz (DateTimeZone) - DateTimeZone PHP object.
     * @return string - date format, null string if false.
     */
    public static function getDateTimeString($format, $time, $tz = null)
    {
        try {
            return self::createFromFormat($format, $time, $tz)->toDateTimeString();
        } catch (Exception $e) {
            return '';
        }
    }

    public function isLater($dt)
    {
        if ($this->getTimestamp() > $dt->getTimestamp()) {
            return true;
        }

        return false;
    }

    public function isEarlier($dt)
    {
        if ($this->getTimestamp() < $dt->getTimestamp()) {
            return true;
        }

        return false;
    }

    /**
     * Getting date string with format yyyy-mm-dd (standard date format of database)
     * @param $format (string) - a format to create from format of DateTime
     * @param $time (string) - string value of date time.
     * @param $tz (DateTimeZone) - DateTimeZone PHP object.
     * @return string - date format, null string if false.
     */
    public static function getDateString($format, $time, $tz = null)
    {
        try {
            return self::createFromFormat($format, $time, $tz)->toDateString();
        } catch (Exception $e) {
            return '';
        }
    }

    /**
     * Format the instance as date
     * @return string
     */
    public function toDateString()
    {
        return $this->format(self::DB_DATE);
    }

    public function isEmpty()
    {
        return ($this->getTimeStamp() < 0 || $this->getTimeStamp() === false);
    }
    /**
     * Create a Carbon instance from a specific format.
     * @param string                   $format
     * @param string                   $time
     * @param DateTimeZone|string|null $tz
     * @throws InvalidArgumentException
     * @return static
     */
    public static function createFromFormat($format, $time, $tz = null)
    {
        if ($tz !== null) {
            $dt = parent::createFromFormat($format, $time, static::safeCreateDateTimeZone($tz));
        } else {
            $dt = parent::createFromFormat($format, $time);
        }

        if ($dt instanceof DateTime) {
            return static::instance($dt);
        }

        $errors = static::getLastErrors();
        throw new InvalidArgumentException(implode(PHP_EOL, $errors['errors']));
    }
}
