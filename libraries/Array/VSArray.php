<?php
/**
 * Class VSArray
 */

require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Interfaces' . DS . 'ConvertibleInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Interfaces' . DS . 'DebuggableInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Interfaces' . DS . 'DoubleEndedQueueInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Interfaces' . DS . 'SortableInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Interfaces' . DS . 'TraversableInterface' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Traits' . DS . 'ConvertibleTrait' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Traits' . DS . 'DebuggableTrait' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Traits' . DS . 'DoubleEndedQueueTrait' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Traits' . DS . 'SortableTrait' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'Traits' . DS . 'TraversableTrait' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'AbstractArray' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Arrayzy' . DS . 'src' . DS . 'ArrayImitator' . PHP_EXT;
require_once VS_VENDOR_PATH . 'utilphp' . DS . 'src' . DS . 'utilphp' . DS . 'util' . PHP_EXT;
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Arr' . PHP_EXT;
use Arrayzy\ArrayImitator as A;
use JBZoo\Utils\Arr;
use utilphp\util as util;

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

    public static function getAliasModules() {
        $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
        $modules        = VSJson::decode($moduleJsonPath);
        return $modules['allow_alias'];
    }

    public static function getCoreModules() {
        $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
        $modules        = VSJson::decode($moduleJsonPath);
        return $modules['modules_cores'];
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
    {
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
