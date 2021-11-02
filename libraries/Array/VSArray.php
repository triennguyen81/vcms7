<?php
/**
 * Class VSArray
 * Contain all method for array processing.
 * @category Library
 * @package Array
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0
 */

class VSArray
{
    private static $__instance = null;

    public static function shuffle(&$array = []) {
        shuffle($array);

        return $array;
    }

    /**
     * Creates an array by using one array for keys and another for its values.
     * @param  array  $keys     - Array of keys to be used. Illegal values for key will be converted to string.
     * @param  array  $values   - Array of values to be used.
     * @return array - The combined array, FALSE if the number of elements for each array isn't equal.
     * @link http://php.net/manual/en/function.array-combine.php
     */
    public static function combine($keys = [], $values = [])
    {
        return array_combine($keys, $values);
    }

    /**
     * Positionize elements of array as a circle.
     * @param  array  $array
     * @param  integer $resetAtIndex - Move the element at index to position 0.
     * @return array
     */
    public static function rotate($array, $resetAtIndex = 0)
    {
        $count              = count($array);
        $sliceElements      = self::slice($array, 0, $resetAtIndex, null, true);
        $repositionElements = self::slice($array, $resetAtIndex, null, true);
        foreach ($sliceElements as $key => $element) {
            $repositionElements[$key] = $element;
        }

        return $repositionElements;
    }

    /**
     * Reverse array order.
     * @param  array  $array
     * @return array
     */
    public static function reverse($array = [])
    {
        return array_reverse($array);
    }

    /**
     * Get last element of an array.
     * @param  array $array
     * @return mixed
     */
    public static function last(&$array)
    {
        return end($array);
    }

    /**
     * Check if a value existed in array.
     * @param  mixed  $value
     * @param  array  $array
     * @return boolean
     */
    public static function has($value, $array)
    {
        return in_array($value, $array);
    }

    /**
     * Check if a key exist in an array.
     * @param  string  $key
     * @param  array  $array
     * @return boolean
     */
    public static function hasKey($key, $array)
    {
        return isset($array[$key]);
    }

    /**
     * Count number of element of an array.
     * @param  array  $array
     * @return integer
     */
    public static function count($array = [])
    {
        return count($array);
    }

    /**
     * Check if an object is an array.
     * @param  mixed $array
     * @return boolean
     */
    public static function valid($array = null)
    {
        return is_array($array);
    }
    /**
     * Get first element of an array.
     * @param  array $array
     * @return mixed
     * @see http://php.net/manual/en/function.reset.php
     */
    public static function first($array)
    {
        return reset($array);
    }

    public static function previous(&$array)
    {
        return prev($array);
    }

    public static function next(&$array)
    {
        return next($array);
    }

    /**
     * Get element of array at current pointer.
     * @param  array $array
     * @return mixed
     */
    public static function current(&$array)
    {
        return current($array);
    }

    /**
     * Extract the slice of an array.
     * @param  array  $array
     * @param  integer  $offset
     * @param  integer  $length
     * @param  boolean $preserveKeys
     * @return Returns the slice. If the offset is larger than the size of the array then returns an empty array.
     * @see http://php.net/manual/en/function.array_slice.php
     */
    public static function slice($array, $offset, $length = null, $preserveKeys = false)
    {
        return array_slice($array, intval($offset), $length, $preserveKeys);
    }

    /**
     * Pop the element off the end of array.
     * Same as php array_pop but have option to preserve key.
     * @param  array $array
     * @return mixed       - Returns the last value of array. If array is empty (or is not an array), NULL will be returned.
     * @see http://php.net/manual/en/function.array-pop.php
     */
    public static function pop(&$array = [], $preserveKeys = true)
    {
        if (empty($array) || !self::valid($array)) {
            return null;
        }

        if (false === $preserveKeys) {
            return array_pop($array);
        }

        $total = self::count($array);
        $count = 1;
        foreach ($array as $key => $value) {
            if ($count == $total) {
                self::remove($key, $array);
                return $value;
            }

            $count++;
        }
    }

    /**
     * Remove an element of array by it's key.
     * @param  array $array
     * @param  string $key
     */
    public static function remove($key, &$array)
    {
        unset($array[$key]);

        return $array;
    }

    /**
     * Prepend one or more elements to the beginning of an array.
     * @param array $array - The array to prepend element to.
     * @param mixed $value1 - Value to prepend.
     * @param [mixed $value2[, mixed $value3]...]
     * @return array
     */
    public static function unshift(&$array, $value1)
    {
        $params = array_merge(
            array(&$array, $value1),
            array_slice(func_get_args(), 2)
        );

        $result = call_user_func_array('array_unshift', $params);

        return $result;
    }
    /**
     * Shift an element off the beginning of array.
     * Same as php array_shift but have option to preserve keys.
     * @param  array $array
     * @return mixed       - Returns the shifted value, or NULL if array is empty or is not an array.
     * @link http://php.net/manual/en/function.array-shift.php
     */
    public static function shift(&$array = [], $preserveKeys = true)
    {
        if (empty($array) || !self::valid($array)) {
            return null;
        }

        if (false === $preserveKeys) {
            return array_shift($array);
        }

        foreach ($array as $key => $value) {
            unset($array[$key]);
            return $value;
        }
    }

    /**
     * Remove elements of array by specific keys.
     * @param  array $array
     * @param  array $keys - List of keys to remove.
     * @return array
     */
    public static function removeKeys($array, $keys = [])
    {
        if (empty($keys)) {
            return $array;
        }

        foreach ($keys as $key) {
            if (self::hasKey($key, $array)) {
                self::remove($key, $array);
            }

        }

        return $array;
    }

    /**
     * Convert each element of array to alphanumeric string.
     * @param  array  $array
     * @return array
     * @see VSString::unicodeAlphaNumeric()
     */
    public static function unicodeAlphaNumeric($array = [])
    {
        foreach ($array as $key => $value) {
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
    public static function trim(&$array = [], $character_mask = " \t\n\r\0\x0B")
    {
        foreach ($array as $key => $value) {
            $array[$key] = trim($value);
        }

        return $array;
    }

    /**
     * Remove all empty value of elements in array.
     * @param  array  $array
     * @return array
     */
    public static function removeEmpty(&$array = [], $recursive = false)
    {
        if (!self::valid($array)) {
            return $array;
        }

        foreach ($array as $key => $element) {
            if ($recursive && self::valid($element)) {
                $element = self::removeEmpty($element, $recursive);
            }

            if (empty($element)) {
                self::remove($key, $array);
            }

        }

        return $array;
    }

    /**
     * Remove all null value (null or '') of element in array.
     * @param  array  $array
     * @return array
     */
    public static function removeNull(&$array = [], $recursive = false)
    {
        if (!self::valid($array)) {
            return $array;
        }

        foreach ($array as $key => $element) {
            if ($recursive && self::valid($element)) {
                $element = self::removeNull($element, $recursive);
                if (empty($element)) {
                    self::remove($key, $array);
                }

                continue;

                $array[$key] = $element;
                continue;
            }

            if (is_null($element) || $element === '') {
                self::remove($key, $array);
            }

        }

        return $array;
    }

    /**
     * Make an array unique value.
     * @param  array  $array
     * @return array
     * @see http://php.net/manual/en/function.array-unique.php
     */
    public static function unique($array = [], $sortFlag = SORT_STRING)
    {
        return array_unique($array, $sortFlag);
    }

    /**
     * Parse all element's value of array to integer.
     * @param  array  $array - Array to parse its elements.
     * @return array        - Array with all value parsed to int.
     */
    public static function parseInt($array = [], $removeNull = true, $unique = false)
    {
        if (!self::valid($array)) {
            return false;
        }

        foreach ($array as $k => $v) {
            if ($removeNull && empty($v)) {
                self::remove($k, $array);
                continue;
            }
            $array[$k] = intval($v);
        }

        if ($unique === true) {
            $array = self::unique($array);
        }

        return $array;
    }

    /**
     * Get values of an array.
     * @param  array  $array - Array to get its values.
     * @return array        - Values of array.
     */
    public static function values($array = [])
    {
        return array_values($array);
    }

    /**
     * Get list keys of an array.
     * @param  array  $array - Array to get its keys.
     * @param mixed   $searchValue - If specified, then only keys containing these values are returned.
     * @param bool $strict - Determines if strict comparison (===) should be used during the search.
     * @return array        - List of keys.
     */
    public static function keys($array = [], $searchValue = null, $strict = false)
    {
        if (!is_array($array)) {
            return [];
        }

        if (!empty($searchValue)) {
            return array_keys($array, $searchValue, $strict);
        }

        return array_keys($array);
    }

    public static function add()
    {
        $arguments = func_get_args();
        $array     = [];
        foreach ($arguments as $argument) {
            if (self::valid($argument)) {
                $array += $argument;
            } elseif ($argument !== null) {
                $array += array($argument);
            }

        }

        return $array;
    }

    /**
     * Merge all arguments to an array.
     * @return array - Array after merged.
     */
    public static function merge()
    {
        $arguments = func_get_args();
        $array     = [];
        foreach ($arguments as $argument) {
            if (self::valid($argument)) {
                $array = array_merge($array, $argument);
            } else {
                $array = array_merge($array, array($argument));
            }

        }

        return $array;
    }

    /**
     * Flatten a multi-dimensional array into a one dimensional array.
     * @param  array   $array         The array to flatten
     * @param  boolean $preserveKeys  Whether or not to preserve array keys.
     *                                Keys from deeply nested arrays will
     *                                overwrite keys from shallowy nested arrays
     * @return array
     */
    public static function flatten(array $array, $preserveKeys = true)
    {
        $tempArray = new RecursiveIteratorIterator(new RecursiveArrayIterator($array));
        return iterator_to_array($tempArray, false);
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
        $tempArray = [];

        if (self::valid($array)) {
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

            if (self::valid($value) && isset($merged[$key]) && self::valid($merged[$key])) {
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

    private function __construct()
    {
    }
}
