<?php
/**
 * Class VSArray
 */

require_once UTILITIES_LIBS_PATH;
use utilphp\util as util;

class VSArray
{
    public function __construct()
    {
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
    {
        if (is_array($moduleName)) {
            $paths = array();
            foreach ($moduleName as $key => $value) {
                $paths[] = array(
                    VS_CORE_PATH . $value . DS . (!empty($className) ? $className . PHP_EXT : ''),
                );
                $paths[] = array(
                    VS_EXTEND_PATH . $value . DS . (!empty($className) ? $className . PHP_EXT : ''),
                );
            }
            return $paths;
        }
        $paths = array(
            VS_CORE_PATH . $moduleName . DS . (!empty($className) ? $className . PHP_EXT : ''),
            VS_EXTEND_PATH . $moduleName . DS . (!empty($className) ? $className . PHP_EXT : ''),
        );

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

}
