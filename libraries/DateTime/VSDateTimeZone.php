<?php
/**
 * Class VSDateTimeZone
 * @category Library
 * @package DateTime
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSDateTimeZone extends DateTimeZone {
    /**
     * Set timezone for system.
     * @param  string $timeZone - E.g 'Asia/Ho_Chi_Minh'.
     * @return This function returns FALSE if the timezone_identifier isn't valid, or TRUE otherwise.
     * @see http://php.net/manual/en/function.date-default-timezone-set.php
     * @see http://php.net/manual/en/timezones.php
     */
    public static function setDefault($timeZone = '') {
        return date_default_timezone_set($timeZone);
    }
}
