<?php
/**
 * Class VSArray
 * @category Library
 * @package Array
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

// require_once VS_VENDOR_PATH . 'utilphp' . DS . 'src' . DS . 'utilphp' . DS . 'util' . PHP_EXT;
// require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Arr' . PHP_EXT;
// use Arrayzy\ArrayImitator as A;
// use JBZoo\Utils\Arr;
// use utilphp\util as util;

class VSArray
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get last element of array. Also set pointer to last element.
     * @param  array $array
     * @return mixed
     * @see http://php.net/manual/en/function.end.php
     */
    public static function last($array) {
        return end($array);
    }

    /**
     * Get first element of array. Also reset pointer to first element of array.
     * @param  array $array
     * @return mixed
     * @see http://php.net/manual/en/function.reset.php
     */
    public static function first($array) {
        return reset($array);
    }

    public static function slice($array, $offset, $length = null, $preserveKeys = false) {
        return array_slice($array, $offset, $length, $preserveKeys);
    }

    /**
     * Pop the element off the end of array.
     * Same as php array_pop but don't reset they key.
     * @param  array $array
     * @return mixed       - Returns the last value of array. If array is empty (or is not an array), NULL will be returned.
     * @see http://php.net/manual/en/function.array-pop.php
     */
    public static function pop(&$array = array()) {
        if(empty($array) || !is_array($array)) return null;

        $total = count($array);
        $count = 1;
        foreach($array as $key => $value) {
            if($count == $total) {
                unset($array[$key]);
                return $value;
            }

            $count++;
        }
    }

    /**
     * Shift an element off the beginning of array.
     * Same as php array_shift but don't reset they key.
     * @param  array $array
     * @return mixed       - Returns the shifted value, or NULL if array is empty or is not an array.
     * @see http://php.net/manual/en/function.array-shift.php
     */
    public static function shift(&$array = array()) {
        if(empty($array) || !is_array($array)) return null;

        foreach($array as $key => $value) {
            unset($array[$key]);
            return $value;
        }
    }

    /**
     * Remove elements of array by specific keys.
     * @param  array $array
     * @param  array  $keys - List of keys to remove.
     * @return array
     */
    public static function removeKeys($array, $keys = array()) {
        if(empty($keys)) return $array;

        foreach($keys as $key) {
            if(isset($array[$key])) unset($array[$key]);
        }

        return $array;
    }

    /**
     * Convert each element of array to alphanumeric string.
     * @param  array  $array
     * @return array
     * @see VSString::unicodeAlphaNumeric()
     */
    public static function unicodeAlphaNumeric($array = array()) {
        foreach($array as $key => $value) {
            $array[$key] = VSString::unicodeAlphaNumeric($value);
        }

        return $array;
    }

    /**
     * Trim each elements of an array.
     * @param  array  $array
     * @return array
     * @see http://php.net/manual/en/function.trim.php
     */
    public static function trim($array = array(), $character_mask=" \t\n\r\0\x0B") {
        foreach($array as $key => $value) {
            $array[$key] = trim($value);
        }

        return $array;
    }

    /**
     * Remove all empty value of elements in array.
     * @param  array  $array
     * @return array
     */
    public static function removeEmpty($array = array(), $recursive = false) {
        if(!is_array($array)) return $array;

        foreach($array as $key => $element) {
            if($recursive && is_array($element)) $element = self::removeNull($element,$recursive);
            if(empty($element)) unset($array[$key]);
        }

        return $array;
    }

    /**
     * Remove all null value (null or '') of element in array.
     * @param  array  $array
     * @return array
     */
    public static function removeNull($array = array(), $recursive = false) {
        if(!is_array($array)) return $array;

        foreach($array as $key => $element) {
            if($recursive && is_array($element)) {
                $element = self::removeNull($element,$recursive);
                if(empty($element)) unset($array[$key]);
                continue;

                $array[$key] = $element;
                continue;
            }

            if(is_null($element) || $element == '') unset($array[$key]);
        }

        return $array;
    }

    public static function unique($array = array()) {
        return array_unique($array);
    }

    /**
     * Parse all element's value of array to integer.
     * @param  array  $array - Array to parse its elements.
     * @return array        - Array with all value parsed to int.
     */
    public static function parseInt($array = array(),$removeNull = true, $unique = false) {
        if(!is_array($array)) return false;

        foreach($array as $k => $v) {
            if($removeNull && empty($v)) {
                unset($array[$k]);
                continue;
            }
            $array[$k] = intval($v);
        }

        if($unique === true) $array = array_unique($array);

        return $array;
    }


    /**
     * Get values of an array.
     * @param  array  $array - Array to get its values.
     * @return array        - Values of array.
     */
    public static function values($array = array()) {
        return array_values($array);
    }

    /**
     * Get list keys of an array.
     * @param  array  $array - Array to get its keys.
     * @return array        - List of keys.
     */
    public static function keys($array = array()) {
        return array_keys($array);
    }

    public static function add() {
        $arguments = func_get_args();
        $array = array();
        foreach($arguments as $argument) {
            if(is_array($argument)) $array += $argument;
            elseif($argument !== null) $array += array($argument);
        }

        return $array;
    }

    /**
     * Merge all arguments to an array.
     * @return array - Array after merged.
     */
    public static function merge() {
        $arguments = func_get_args();
        $array = array();
        foreach($arguments as $argument) {
            if(is_array($argument)) $array = array_merge($array,$argument);
            else $array = array_merge($array,array($argument));
        }

        return $array;
    }

    public static function getVersion($version = "")
    {
        $vers = explode(".", $version);
        if (!isset($vers[1])) {
            $vers[1] = 0;
        }

        $vers[0] = intval($vers[0]);

        return $vers;
    }

    public static function getLibraryNames($className)
    {
        $libraryName  = substr($className, 2, strlen($className));
        $libraryNames = array($libraryName);
        $arr          = preg_split('/(?=[A-Z])/', $libraryName);
        foreach ($arr as $key => $value) {
            if (!empty($value)) {
                $libraryNames[] = $value;
            }
        }
        return $libraryNames;
    }

    public static function getModuleNames($className)
    {
        $moduleName  = VSString::getModuleName($className);
        $moduleNames = array($moduleName);
        $arr         = preg_split('/(?=[A-Z])/', $moduleName);
        foreach ($arr as $key => $value) {
            if (!empty($value)) {
                $moduleNames[] = $value;
            }
        }
        return $moduleNames;
    }

    public static function getLibraryPaths($libraryName, $className = '')
    {
        $paths = array(
            VS_LIBS_PATH . $libraryName . DS . $className . PHP_EXT,
        );
        return $paths;
    }

    public static function getModulePaths($moduleName, $className = '')
    {throw new VSException('aaa');
        $coreModules = self::getCoreModules();
        if (empty($coreModules) || !is_array($coreModules)) {
            return;
        }
        $paths         = array();
        if (is_array($moduleName)) {
            foreach ($moduleName as $key => $value) {
                if (in_array($value, $coreModules)) {
                    $paths[] = VS_CORE_PATH . $value . DS . (!empty($className) ? $className . PHP_EXT : '');
                }
                $paths[] = VS_EXTEND_PATH . $value . DS . (!empty($className) ? $className . PHP_EXT : '');
            }
            return $paths;
        }
        if (in_array($moduleName, $coreModules)) {
            $paths[] = VS_CORE_PATH . $moduleName . DS . (!empty($className) ? $className . PHP_EXT : '');
        }
        $paths[] = VS_EXTEND_PATH . $moduleName . DS . (!empty($className) ? $className . PHP_EXT : '');
        //s($paths);exit;

        return $paths;
    }

    /**
     * Flatten a multi-dimensional array into a one dimensional array.
     *
     * Contributed by Theodore R. Smith of PHP Experts, Inc. <http://www.phpexperts.pro/>
     *
     * @param  array   $array         The array to flatten
     * @param  boolean $preserve_keys Whether or not to preserve array keys.
     *                                Keys from deeply nested arrays will
     *                                overwrite keys from shallowy nested arrays
     * @return array
     */
    public static function arrayFlatten(array $array, $preserve_keys = true)
    {
        util::array_flatten($array, $preserve_keys);
    }

    /**
     * Make a simple array consisting of key=>value pairs, that can be used
     * in select-boxes in forms.
     *
     * @param array  $array
     * @param string $key
     * @param string $value
     *
     * @return array
     */
    public static function makeValuePairs($array, $key, $value)
    {
        $tempArray = array();

        if (is_array($array)) {
            foreach ($array as $item) {
                if (empty($key)) {
                    $tempArray[] = $item[$value];
                } else {
                    $tempArray[$item[$key]] = $item[$value];
                }
            }
        }

        return $tempArray;
    }

    /**
     * array_merge_recursive does indeed merge arrays, but it converts values with duplicate
     * keys to arrays rather than overwriting the value in the first array with the duplicate
     * value in the second array, as array_merge does. I.e., with array_merge_recursive,
     * this happens (documented behavior):
     *
     * array_merge_recursive(array('key' => 'org value'), array('key' => 'new value'));
     *     => array('key' => array('org value', 'new value'));
     *
     * array_merge_recursive_distinct does not change the datatypes of the values in the arrays.
     * Matching keys' values in the second array overwrite those in the first array, as is the
     * case with array_merge, i.e.:
     *
     * array_merge_recursive_distinct(array('key' => 'org value'), array('key' => 'new value'));
     *     => array('key' => array('new value'));
     *
     * Parameters are passed by reference, though only for performance reasons. They're not
     * altered by this function.
     *
     * @param array $array1
     * @param array $array2
     *
     * @return array
     *
     * @author Daniel <daniel (at) danielsmedegaardbuus (dot) dk>
     * @author Gabriel Sobrinho <gabriel (dot) sobrinho (at) gmail (dot) com>
     * @author Bob den Otter for Bolt-specific excludes
     */
    public static function mergeRecursiveDistinct(array &$array1, array &$array2)
    {
        $merged = $array1;

        foreach ($array2 as $key => &$value) {
            // if $key = 'accept_file_types, don't merge.
            if ($key == 'accept_file_types') {
                $merged[$key] = $array2[$key];
                continue;
            }

            if (is_array($value) && isset($merged[$key]) && is_array($merged[$key])) {
                $merged[$key] = static::mergeRecursiveDistinct($merged[$key], $value);
            } else {
                $merged[$key] = $value;
            }
        }

        return $merged;
    }

    /**
     * Check if an array is indexed or associative.
     *
     * @param array $arr
     *
     * @return boolean True if indexed, false if associative
     */
    public static function isIndexedArray(array $arr)
    {
        foreach ($arr as $key => $val) {
            if ($key !== (int) $key) {
                return false;
            }
        }

        return true;
    }
}
