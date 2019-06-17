<?php
/**
 * Class VSNumber
 * @category Library
 * @package Number
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSNumber
{
    public static function format($number = 0, $decimals = 0, $decPoint = ".", $thousandsSep = ",")
    {
        return number_format($number, $decimals, $decPoint, $thousandsSep);
    }

    public static function parseFloat($number = 0)
    {
        return floatval($number);
    }

    public static function parseInt($number = 0)
    {
        return intval(VSString::replace($number, ","));
    }

    public static function roundUp($number = 0)
    {
        return ceil($number);
    }

    public static function roundDown($number = 0)
    {
        return floor($number);
    }

    public static function roundMiddle($number = 0, $precision = 2)
    {
        return round($number, $precision);
    }

    /**
     * Finds whether a variable is a number or a numeric string
     * @param  mixed $var
     * @return bool  Returns TRUE if $var is a number or a numeric string, FALSE otherwise.
     */
    public static function valid($var)
    {
        return is_numeric($var);
    }
}
